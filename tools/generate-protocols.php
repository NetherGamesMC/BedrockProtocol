<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\tools;

use pocketmine\network\mcpe\protocol\layout\attribute\DeclaresConnection;
use pocketmine\network\mcpe\protocol\layout\attribute\DeclaresRakNetVersions;
use pocketmine\network\mcpe\protocol\layout\attribute\DescribesPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\OverridesLayout;
use pocketmine\network\mcpe\protocol\layout\attribute\ProtocolVersion;
use pocketmine\network\mcpe\protocol\layout\attribute\RemovesPacket;
use pocketmine\network\mcpe\protocol\layout\attribute\Variants;
use pocketmine\network\mcpe\protocol\layout\FrameLayout;
use pocketmine\network\mcpe\protocol\layout\PacketLayout;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use function array_key_exists;
use function array_keys;
use function array_map;
use function array_slice;
use function count;
use function dirname;
use function file_get_contents;
use function file_put_contents;
use function fwrite;
use function glob;
use function implode;
use function is_file;
use function ksort;
use function lcfirst;
use function preg_match;
use function preg_replace;
use function sprintf;
use function str_replace;
use function str_starts_with;
use function strlen;
use function strnatcmp;
use function strrpos;
use function substr;
use function uasort;
use function uksort;
use const STDERR;

require dirname(__DIR__) . '/vendor/autoload.php';

$check = false;
$rootDir = 'src/version';
foreach(array_slice($argv, 1) as $arg){
	if($arg === "--check"){
		$check = true;
	}elseif(str_starts_with($arg, "--root=")){
		$rootDir = substr($arg, 7);
	}else{
		fwrite(STDERR, "Unknown argument $arg\n");
		exit(2);
	}
}
$projectDir = dirname(__DIR__);
$srcDir = $projectDir . '/src';
$scanDir = $projectDir . '/' . $rootDir;

const NS = 'pocketmine\\network\\mcpe\\protocol\\';

function classOf(string $file, string $srcDir) : string{
	return NS . str_replace('/', '\\', substr($file, strlen($srcDir) + 1, -4));
}

/**
 * @return list<object>
 */
function attrs(\ReflectionClass $c, string $attr) : array{
	return array_map(fn(\ReflectionAttribute $a) => $a->newInstance(), $c->getAttributes($attr));
}

function propertyName(string $rootClass) : string{
	$short = substr($rootClass, (int) strrpos($rootClass, '\\') + 1);
	return lcfirst(preg_replace('/Layout$/', '', $short) ?? $short);
}

final class Imports{
	/** @var array<string, string> fqn => alias */
	private array $aliases = [];
	/** @var array<string, string> alias => fqn */
	private array $used = [];

	public function ref(string $fqn) : string{
		if(isset($this->aliases[$fqn])){
			return $this->aliases[$fqn];
		}
		$short = substr($fqn, (int) strrpos($fqn, '\\') + 1);
		$alias = $short;
		if(isset($this->used[$alias])){
			$alias = preg_match('/\\\\v(\d+_\d+_\d+)\\\\/', $fqn, $m) === 1 ? 'V' . $m[1] . $short : $short . count($this->used);
		}
		$this->aliases[$fqn] = $alias;
		$this->used[$alias] = $fqn;
		return $alias;
	}

	public function uses() : string{
		ksort($this->used);
		$lines = [];
		foreach($this->used as $alias => $fqn){
			$short = substr($fqn, (int) strrpos($fqn, '\\') + 1);
			$lines[$fqn] = $alias === $short ? "use $fqn;" : "use $fqn as $alias;";
		}
		ksort($lines);
		return implode("\n", $lines);
	}
}

function connectionCode(DeclaresConnection $c, object $im) : string{
	return sprintf('new %s(%s::%s, %s::%s, %s::%s, %s::%s)',
		$im->ref(\pocketmine\network\mcpe\protocol\layout\connection\ConnectionFormat::class),
		$im->ref($c->envelope::class), $c->envelope->name,
		$im->ref($c->compression::class), $c->compression->name,
		$im->ref($c->cipher::class), $c->cipher->name,
		$im->ref($c->handshake::class), $c->handshake->name
	);
}

$declarations = [];
foreach(glob($scanDir . '/v*/V*.php') ?: [] as $file){
	$class = classOf($file, $srcDir);
	$ref = new \ReflectionClass($class);
	$version = $ref->getAttributes(ProtocolVersion::class)[0] ?? throw new \RuntimeException("$class has no #[ProtocolVersion]");
	$v = $version->newInstance();
	$folder = dirname($file);
	$entry = ['class' => $class, 'version' => $v, 'removes' => array_map(fn(RemovesPacket $r) => $r->packetClass, attrs($ref, RemovesPacket::class)), 'connection' => ($ref->getAttributes(DeclaresConnection::class)[0] ?? null)?->newInstance(), 'rakNet' => ($ref->getAttributes(DeclaresRakNetVersions::class)[0] ?? null)?->newInstance(), 'packets' => [], 'commons' => [], 'frame' => null];

	foreach(glob($folder . '/layout/*.php') ?: [] as $layoutFile){
		$c = new \ReflectionClass(classOf($layoutFile, $srcDir));
		if(!$c->isAbstract() && $c->isSubclassOf(FrameLayout::class)){
			if($entry['frame'] !== null){
				throw new \RuntimeException("$class declares two frame layouts");
			}
			$entry['frame'] = $c->getName();
			continue;
		}
		if($c->isAbstract() || !$c->isSubclassOf(PacketLayout::class)){
			continue;
		}
		$d = $c->getAttributes(DescribesPacket::class)[0] ?? throw new \RuntimeException($c->getName() . " is a packet layout without #[DescribesPacket]");
		$d = $d->newInstance();
		$entry['packets'][$d->packetClass] = ['layout' => $c->getName(), 'id' => $d->id];
	}
	foreach(glob($folder . '/layout/common/*.php') ?: [] as $layoutFile){
		$c = new \ReflectionClass(classOf($layoutFile, $srcDir));
		$variants = $c->getAttributes(Variants::class)[0] ?? null;
		if($c->isAbstract() || (!$c->isSubclassOf(TypeLayout::class) && $variants === null)){
			continue;
		}
		$override = $c->getAttributes(OverridesLayout::class)[0] ?? null;
		$override = $override?->newInstance();
		$root = $override?->root ?? $c->getName();
		$entry['commons'][$root] = ['class' => $c->getName(), 'variants' => $variants?->newInstance(), 'isRoot' => $override === null];
	}
	$declarations[$class] = $entry;
}

$roots = [];
foreach($declarations as $entry){
	foreach($entry['commons'] as $root => $c){
		if(!$c['isRoot']){
			continue;
		}
		$name = propertyName($root);
		if(isset($roots[$name]) && $roots[$name]['root'] !== $root){
			throw new \RuntimeException("Two roots are named $name");
		}
		if($c['variants'] !== null){
			$roots[$name] = ['root' => $root, 'kind' => 'variants', 'value' => $c['variants']->valueClass];
		}else{
			$type = (new \ReflectionMethod($c['class'], 'describe'))->getReturnType();
			if(!$type instanceof \ReflectionNamedType || $type->isBuiltin() && $type->getName() === 'object'){
				throw new \RuntimeException($c['class'] . "::describe() must declare the class it returns");
			}
			$roots[$name] = ['root' => $root, 'kind' => 'type', 'value' => $type->getName()];
		}
	}
}
ksort($roots);
foreach($declarations as $entry){
	foreach($entry['commons'] as $root => $c){
		if(!$c['isRoot'] && !array_key_exists(propertyName($root), $roots)){
			throw new \RuntimeException($c['class'] . " overrides $root, which is not a root");
		}
	}
}

/**
 * @return list<array>
 */
function chain(array $declarations, string $class) : array{
	$entry = $declarations[$class] ?? throw new \RuntimeException("Unknown declaration $class");
	$parent = $entry['version']->extends;
	return $parent === null ? [$entry] : [...chain($declarations, $parent), $entry];
}

$protocols = [];
foreach($declarations as $class => $entry){
	$packets = [];
	$commons = [];
	$frame = null;
	$connection = null;
	$rakNet = null;
	foreach(chain($declarations, $class) as $step){
		$frame = $step['frame'] ?? $frame;
		$connection = $step['connection'] ?? $connection;
		$rakNet = $step['rakNet'] ?? $rakNet;
		foreach($step['removes'] as $removed){
			unset($packets[$removed]);
		}
		foreach($step['packets'] as $packetClass => $p){
			$packets[$packetClass] = ['layout' => $p['layout'], 'id' => $p['id'] ?? ($packets[$packetClass]['id'] ?? throw new \RuntimeException("$packetClass has no id in " . $step['class']))];
		}
		foreach($step['commons'] as $root => $c){
			$commons[$root] = $c;
		}
	}
	$ids = [];
	foreach($packets as $packetClass => $p){
		if(isset($ids[$p['id']])){
			throw new \RuntimeException(sprintf("Packets %s and %s share the id 0x%x in %s", $ids[$p['id']], $packetClass, $p['id'], $entry['version']->key));
		}
		$ids[$p['id']] = $packetClass;
	}
	ksort($packets);
	uasort($packets, fn(array $a, array $b) => $a['id'] <=> $b['id']);
	$protocols[$entry['version']->key] = ['version' => $entry['version'], 'packets' => $packets, 'commons' => $commons, 'frame' => $frame ?? throw new \RuntimeException("$class has no frame layout"), 'connection' => $connection ?? throw new \RuntimeException("$class declares no connection format"), 'rakNet' => $rakNet ?? throw new \RuntimeException("$class declares no RakNet versions")];
}
uksort($protocols, fn(string $a, string $b) => strnatcmp($a, $b));

const LICENSE = "/*\n * This file is part of BedrockProtocol.\n * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>\n *\n * BedrockProtocol is free software: you can redistribute it and/or modify\n * it under the terms of the GNU Lesser General Public License as published by\n * the Free Software Foundation, either version 3 of the License, or\n * (at your option) any later version.\n */\n\ndeclare(strict_types=1);\n\n//GENERATED by tools/generate-protocols.php, do not edit\n\n";

$ic = new Imports();
$props = [];
$docs = [];
foreach($roots as $name => $r){
	if($r['kind'] === 'variants'){
		$props[] = "\t\tpublic readonly VariantLayout \$$name,";
		$docs[] = "\t * @phpstan-param VariantLayout<" . $ic->ref($r['value']) . "> \$$name";
	}else{
		$props[] = "\t\tpublic readonly TypeLayout \$$name,";
		$docs[] = "\t * @phpstan-param TypeLayout<" . $ic->ref($r['value']) . "> \$$name";
	}
}
$common = "<?php\n\n" . LICENSE . "namespace pocketmine\\network\\mcpe\\protocol\\layout;\n\n" . ($props === [] ? "" : $ic->uses() . "\n\n")
	. "/**\n * One typed property per wire form, in the order of its name.\n */\nfinal class CommonLayouts{" . ($props === [] ? "}\n" : "\n\n\t/**\n" . implode("\n", $docs) . "\n\t */\n\tpublic function __construct(\n" . implode("\n", $props) . "\n\t){}\n}\n");

$im = new Imports();
$CommonLayouts = $im->ref(NS . 'layout\\CommonLayouts');
$MissingLayout = $im->ref(NS . 'layout\\MissingLayout');
$ProtocolClass = $im->ref(NS . 'layout\\Protocol');
$TypeLayoutClass = $im->ref(NS . 'layout\\TypeLayout');
$DefaultId = $im->ref(NS . 'layout\\UnsignedVarIntVariantId');
$VariantClass = $im->ref(NS . 'layout\\Variant');
$VariantLayoutClass = $im->ref(NS . 'layout\\VariantLayout');
$body = "/** @var array<string, \\Closure() : $ProtocolClass> the protocols by key; each is built on demand, per thread */\nreturn [\n";
foreach($protocols as $key => $p){
	$body .= "\t'$key' => static function() : $ProtocolClass{\n";
	foreach($roots as $name => $r){
		if($r['kind'] !== 'type'){
			continue;
		}
		if(isset($p['commons'][$r['root']])){
			$body .= "\t\t\$$name = new " . $im->ref($p['commons'][$r['root']]['class']) . "();\n";
		}else{
			$body .= "\t\t/** @var $TypeLayoutClass<" . $im->ref($r['value']) . "> \$$name */\n\t\t\$$name = $MissingLayout::create('$name', '$key');\n";
		}
	}
	foreach($roots as $name => $r){
		if($r['kind'] !== 'variants'){
			continue;
		}
		$c = $p['commons'][$r['root']] ?? null;
		if($c === null){
			$body .= "\t\t/** @var $VariantLayoutClass<" . $im->ref($r['value']) . "> \$$name */\n\t\t\$$name = new $VariantLayoutClass($DefaultId::describe(...), []);\n";
			continue;
		}
		$v = $c['variants'];
		$id = $v->id === null ? "$DefaultId::describe(...)" : $im->ref($v->id[0]) . '::' . $v->id[1] . '(...)';
		$cases = [];
		foreach($v->variants as $variantId => [$valueClass, $layoutRoot]){
			$cases[] = "\t\t\tnew $VariantClass($variantId, " . $im->ref($valueClass) . "::class, \$" . propertyName($layoutRoot) . "),";
		}
		$body .= "\t\t\$$name = new $VariantLayoutClass($id, [\n" . implode("\n", $cases) . "\n\t\t]" . ($v->nullId === null ? '' : ", $v->nullId") . ");\n";
	}
	$body .= "\n\t\treturn new $ProtocolClass('$key', {$p['version']->network}, '{$p['version']->game}', [\n";
	foreach($p['packets'] as $packetClass => $l){
		$body .= sprintf("\t\t\tnew %s(0x%02x, %s::class),\n", $im->ref($l['layout']), $l['id'], $im->ref($packetClass));
	}
	$named = [];
	foreach(array_keys($roots) as $name){
		$named[] = "\t\t\t$name: \$$name,";
	}
	$body .= "\t\t], new $CommonLayouts(" . ($named === [] ? "" : "\n" . implode("\n", $named) . "\n\t\t") . "), new " . $im->ref($p['frame']) . "(), " . connectionCode($p['connection'], $im) . ", [" . implode(", ", $p['rakNet']->versions) . "]" . ");\n\t},\n";
}
$body .= "];\n";
$out = "<?php\n\n" . LICENSE . $im->uses() . "\n\n" . $body;

$index = "<?php\n\n" . LICENSE . "/** @var list<array{string, int, string, int|null, class-string, list<int>}> [key, network number, game version, legacy alias, frame layout, RakNet versions], read by the ProtocolResolver */\nreturn [\n";
foreach($protocols as $key => $p){
	$index .= "\t['$key', {$p['version']->network}, '{$p['version']->game}', " . ($p['version']->legacyAlias ?? 'null') . ", \\" . $p['frame'] . "::class, [" . implode(", ", $p['rakNet']->versions) . "]],\n";
}
$index .= "];\n";

$files = [
	$srcDir . '/layout/CommonLayouts.php' => $common,
	$scanDir . '/index.php' => $index,
	$scanDir . '/manifest.php' => $out,
];
$stale = false;
foreach($files as $path => $content){
	$current = is_file($path) ? file_get_contents($path) : null;
	if($check){
		if($current !== $content){
			fwrite(STDERR, "Stale: $path\n");
			$stale = true;
		}
	}else{
		file_put_contents($path, $content);
		echo "Wrote $path\n";
	}
}
exit($stale ? 1 : 0);
