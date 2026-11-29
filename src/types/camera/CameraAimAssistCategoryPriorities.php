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

final class CameraAimAssistCategoryPriorities{

	/**
	 * @param CameraAimAssistCategoryPriority[] $entities
	 * @phpstan-param list<CameraAimAssistCategoryPriority> $entities
	 * @param CameraAimAssistCategoryPriority[] $blocks
	 * @phpstan-param list<CameraAimAssistCategoryPriority> $blocks
	 * @param CameraAimAssistCategoryPriority[] $blockTags
	 * @phpstan-param list<CameraAimAssistCategoryPriority> $blockTags
	 * @param CameraAimAssistCategoryPriority[] $entityTypeFamilies
	 * @phpstan-param list<CameraAimAssistCategoryPriority> $entityTypeFamilies
	 */
	public function __construct(
		private array $entities,
		private array $blocks,
		private array $blockTags,
		private array $entityTypeFamilies,
		private ?int $defaultEntityPriority,
		private ?int $defaultBlockPriority
	){}

	/**
	 * @return CameraAimAssistCategoryPriority[]
	 * @phpstan-return list<CameraAimAssistCategoryPriority>
	 */
	public function getEntities() : array{ return $this->entities; }

	/**
	 * @return CameraAimAssistCategoryPriority[]
	 * @phpstan-return list<CameraAimAssistCategoryPriority>
	 */
	public function getBlocks() : array{ return $this->blocks; }

	/**
	 * @return CameraAimAssistCategoryPriority[]
	 * @phpstan-return list<CameraAimAssistCategoryPriority>
	 */
	public function getBlockTags() : array{ return $this->blockTags; }

	/**
	 * @return CameraAimAssistCategoryPriority[]
	 * @phpstan-return list<CameraAimAssistCategoryPriority>
	 */
	public function getEntityTypeFamilies() : array{ return $this->entityTypeFamilies; }

	public function getDefaultEntityPriority() : ?int{ return $this->defaultEntityPriority; }

	public function getDefaultBlockPriority() : ?int{ return $this->defaultBlockPriority; }
}
