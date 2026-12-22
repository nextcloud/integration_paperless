<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Paperless\Tests\Unit\Listener;

use OCA\Paperless\Listener\FileActionListener;
use OCA\Paperless\Model\Config;
use OCA\Paperless\Service\ConfigService;
use OCP\Collaboration\Resources\LoadAdditionalScriptsEvent;
use OCP\Util;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class FileActionListenerTest extends TestCase {
	private ConfigService&MockObject $configService;
	private \ReflectionProperty $initScripts;

	protected function setUp(): void {
		$this->configService = $this->createMock(ConfigService::class);
		$this->initScripts = new \ReflectionProperty(Util::class, 'scriptsInit');
		$this->initScripts->setValue(null, []);
	}

	public function testAddsFileActionScriptWhenConfigIsComplete(): void {
		$this->configService->method('getConfig')->willReturn(new Config('https://paperless.example', 'secret'));

		(new FileActionListener($this->configService))->handle(new LoadAdditionalScriptsEvent());

		$this->assertContains('integration_paperless/js/integration_paperless-file_action', $this->initScripts->getValue());
	}

	public function testDoesNotAddFileActionScriptWhenConfigIsIncomplete(): void {
		$this->configService->method('getConfig')->willReturn(new Config('', ''));

		(new FileActionListener($this->configService))->handle(new LoadAdditionalScriptsEvent());

		$this->assertNotContains('integration_paperless/js/integration_paperless-file_action', $this->initScripts->getValue());
	}
}
