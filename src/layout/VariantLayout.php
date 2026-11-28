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

namespace pocketmine\network\mcpe\protocol\layout;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\PacketDecodeException;

/**
 * @phpstan-template-covariant T of object
 */
final class VariantLayout{
	/** @phpstan-var array<int, Variant<T>> */
	private array $byId = [];
	/** @phpstan-var array<class-string<T>, int> */
	private array $idByClass = [];

	/**
	 * @phpstan-param \Closure(PacketDescriber, int|null) : int $id how the id is described, which an era may change
	 * @phpstan-param list<Variant<T>> $variants
	 * @phpstan-param int|null $nullId the id that stands for no value, if the field can be null
	 */
	public function __construct(
		public readonly \Closure $id,
		array $variants,
		public readonly ?int $nullId = null
	){
		foreach($variants as $v){
			$this->byId[$v->id] = $v;
			$this->idByClass[$v->class] = $v->id;
		}
	}

	/** @phpstan-return Variant<T> */
	public function variant(int $id) : Variant{
		return $this->byId[$id] ?? throw new PacketDecodeException("Unknown variant $id");
	}

	public function idOf(object $value) : int{
		return $this->idByClass[$value::class] ?? throw new \InvalidArgumentException("No variant for " . $value::class);
	}
}
