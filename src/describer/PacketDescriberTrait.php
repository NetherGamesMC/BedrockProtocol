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

namespace pocketmine\network\mcpe\protocol\describer;

use pocketmine\network\mcpe\protocol\layout\VariantLayout;

/**
 * @phpstan-require-implements PacketDescriber
 */
trait PacketDescriberTrait{

	public function optional(mixed $value, \Closure $describe) : mixed{
		return $this->bool($value !== null) ? $describe($this, $value) : null;
	}

	public function doubleOptional(mixed $value, \Closure $describe) : mixed{
		$this->dummyOptional();
		return $this->optional($value, $describe);
	}

	public function variant(?object $value, VariantLayout $layout) : object{
		$id = ($layout->id)($this, $value === null ? null : $layout->idOf($value));
		return $layout->variant($id)->describe($this, $value);
	}

	public function nullableVariant(?object $value, VariantLayout $layout) : ?object{
		$nullId = $layout->nullId ?? throw new \LogicException("This variant layout has no id for a missing value");
		$id = ($layout->id)($this, $value === null ? $nullId : $layout->idOf($value));
		if($id === $nullId){
			return null;
		}
		return $layout->variant($id)->describe($this, $value);
	}

	public function mapped(mixed $value, \Closure $describe, \Closure $fromWire, \Closure $toWire) : mixed{
		return $fromWire($describe($this, $value === null ? null : $toWire($value)));
	}
}
