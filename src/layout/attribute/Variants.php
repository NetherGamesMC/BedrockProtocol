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

namespace pocketmine\network\mcpe\protocol\layout\attribute;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class Variants{

	/**
	 * @phpstan-param class-string $valueClass the type of the field
	 * @phpstan-param array<int, array{class-string, class-string}> $variants id => [the class built, the root layout class of its body]
	 * @phpstan-param array{class-string, string}|null $id a static method describing the id, an unsigned VarInt if omitted
	 * @phpstan-param int|null $nullId the id of a field that is null, for a field that can be (see PacketDescriber::nullableVariant())
	 */
	public function __construct(
		public readonly string $valueClass,
		public readonly array $variants,
		public readonly ?array $id = null,
		public readonly ?int $nullId = null
	){}
}
