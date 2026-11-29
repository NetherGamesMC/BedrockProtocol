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

namespace pocketmine\network\mcpe\protocol\version\v1_20_0\layout\common;

use pocketmine\network\mcpe\protocol\describer\PacketDescriber;
use pocketmine\network\mcpe\protocol\layout\TypeLayout;
use pocketmine\network\mcpe\protocol\types\skin\PersonaSkinPiece;
use pocketmine\network\mcpe\protocol\types\skin\PersonaSkinPieceType;
use Ramsey\Uuid\Uuid;
use Ramsey\Uuid\UuidInterface;

/**
 * @phpstan-extends TypeLayout<PersonaSkinPiece>
 */
class PersonaSkinPieceLayout extends TypeLayout{

	public function describe(PacketDescriber $d, object $source) : PersonaSkinPiece{
		$pieceId = $d->string($source->getPieceId());
		$pieceType = $d->mapped(
			$source->getPieceType(),
			static fn(PacketDescriber $d, ?string $type) : string => $d->string($type),
			static fn(string $type) : PersonaSkinPieceType => PersonaSkinPieceType::tryFromJsonString($type) ?? PersonaSkinPieceType::UNKNOWN,
			static fn(PersonaSkinPieceType $type) : string => $type->toJsonString()
		);
		$packId = $d->mapped(
			$source->getPackId(),
			static fn(PacketDescriber $d, ?string $id) : string => $d->string($id),
			static fn(string $id) : UuidInterface => Uuid::isValid($id) ? Uuid::fromString($id) : Uuid::fromString(Uuid::NIL),
			static fn(UuidInterface $id) : string => $id->toString()
		);
		$isDefaultPiece = $d->bool($source->isDefaultPiece());
		$productId = $d->string($source->getProductId());

		return new PersonaSkinPiece($pieceId, $pieceType, $packId, $isDefaultPiece, $productId);
	}

	protected function createBlank() : PersonaSkinPiece{
		return new PersonaSkinPiece('', PersonaSkinPieceType::UNKNOWN, Uuid::fromString(Uuid::NIL), false, '');
	}
}
