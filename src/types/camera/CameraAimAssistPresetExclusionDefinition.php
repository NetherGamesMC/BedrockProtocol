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

namespace pocketmine\network\mcpe\protocol\types\camera;

final class CameraAimAssistPresetExclusionDefinition{

	/**
	 * @param string[] $blocks
	 * @phpstan-param list<string> $blocks
	 * @param string[] $entities
	 * @phpstan-param list<string> $entities
	 * @param string[] $blockTags
	 * @phpstan-param list<string> $blockTags
	 * @param string[] $entityTypeFamilies
	 * @phpstan-param list<string> $entityTypeFamilies
	 */
	public function __construct(
		private array $blocks,
		private array $entities,
		private array $blockTags,
		private array $entityTypeFamilies
	){}

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getBlocks() : array{ return $this->blocks; }

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getEntities() : array{ return $this->entities; }

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getBlockTags() : array{ return $this->blockTags; }

	/**
	 * @return string[]
	 * @phpstan-return list<string>
	 */
	public function getEntityTypeFamilies() : array{ return $this->entityTypeFamilies; }
}
