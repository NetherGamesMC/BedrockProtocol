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
 * Since 1.26.60 this is a name and a payload. Older protocols use a flat layout, which is converted from/to the
 * payload; the clock name and the noise name of the environment are lost in that conversion.
 *
 * @see AttributeLayer&AttributesUpdateEnvironment
 */
final class AttributeEnvironment{

	public function __construct(
		private string $name,
		private AttributeEnvironmentPayload $payload
	){}

	public function getName() : string{ return $this->name; }

	public function getPayload() : AttributeEnvironmentPayload{ return $this->payload; }
}
