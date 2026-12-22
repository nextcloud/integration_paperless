<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCAPaperlessTestsUnitService;

use OCA\Paperless\Service\ConfigService;
use OCP\Config\IUserConfig;
use OCP\EventDispatcher\IEventDispatcher;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ConfigServiceTest extends TestCase {
	private IUserConfig&MockObject $userConfig;
	private IEventDispatcher&MockObject $eventDispatcher;

	protected function setUp(): void {
		$this->userConfig = $this->createMock(IUserConfig::class);
		$this->eventDispatcher = $this->createMock(IEventDispatcher::class);
	}

	public function testGetConfigReadsUserValues(): void {
		$this->userConfig->expects($this->exactly(2))
			->method('getValueString')
			->willReturnMap([
				['alice', 'integration_paperless', 'url', '', false, 'https://paperless.example'],
				['alice', 'integration_paperless', 'token', '', false, 'secret'],
			]);

		$config = (new ConfigService($this->userConfig, 'alice', $this->eventDispatcher))->getConfig();

		$this->assertSame('https://paperless.example', $config->url);
		$this->assertSame('secret', $config->token);
		$this->assertTrue($config->isComplete());
	}

	public function testGetConfigWithoutUserIsIncomplete(): void {
		$this->userConfig->expects($this->never())->method('getValueString');

		$config = (new ConfigService($this->userConfig, null, $this->eventDispatcher))->getConfig();

		$this->assertSame('', $config->url);
		$this->assertSame('', $config->token);
		$this->assertFalse($config->isComplete());
	}
}
