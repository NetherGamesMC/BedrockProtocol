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

namespace pocketmine\network\mcpe\protocol\types;

use pocketmine\color\Color;
use pocketmine\math\Vector2;

/**
 * @see LocatorBarWaypointPayload
 */
final class LocatorBarWaypoint{
	public function __construct(
		private int $updateFlag,
		private ?bool $visible,
		private ?WorldPosition $worldPosition,
		private ?int $textureId,
		private ?string $texturePath,
		private ?Vector2 $iconSize,
		private ?Color $color,
		private ?bool $clientPositionAuthority,
		private ?int $actorUniqueId,
	){}

	public function getUpdateFlag() : int{ return $this->updateFlag; }

	public function getVisible() : ?bool{ return $this->visible; }

	public function getWorldPosition() : ?WorldPosition{ return $this->worldPosition; }

	public function getTextureId() : ?int{ return $this->textureId; }

	public function getTexturePath() : ?string{ return $this->texturePath; }

	public function getIconSize() : ?Vector2{ return $this->iconSize; }

	public function getColor() : ?Color{ return $this->color; }

	public function getClientPositionAuthority() : ?bool{ return $this->clientPositionAuthority; }

	public function getActorUniqueId() : ?int{ return $this->actorUniqueId; }
}
