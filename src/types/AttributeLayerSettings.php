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

/**
 * @see AttributeLayer&AttributeUpdateLayerSettings
 */
final class AttributeLayerSettings{

	public function __construct(
		private int $priority,
		private AttributeLayerSettingsWeight $weight,
		private bool $enabled,
		private bool $transitionsPaused,
	){}

	public function getPriority() : int{ return $this->priority; }

	public function getWeight() : AttributeLayerSettingsWeight{ return $this->weight; }

	public function isEnabled() : bool{ return $this->enabled; }

	public function isTransitionsPaused() : bool{ return $this->transitionsPaused; }
}
