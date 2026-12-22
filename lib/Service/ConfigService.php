<?php

declare(strict_types=1);

namespace OCA\Paperless\Service;

use OCA\Paperless\AppInfo\Application;
use OCA\Paperless\AuditLog\Operation;
use OCA\Paperless\Model\Config;
use OCP\Config\IUserConfig;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\PreConditionNotMetException;

class ConfigService {
	/** @psalm-suppress PossiblyUnusedMethod */
	public function __construct(
		private IUserConfig $userConfig,
		private ?string $userId,
		private IEventDispatcher $eventDispatcher,
	) {
	}

	/**
	 * @throws PreConditionNotMetException
	 */
	public function setConfig(Config $config): void {
		if ($this->userId === null) {
			return;
		}
		$serialized = $config->jsonSerialize();
		foreach ($serialized as $key => $value) {
			$this->userConfig->setValueString($this->userId, Application::APP_ID, $key, $value);
		}
		if ($config->token !== '') {
			$this->eventDispatcher->dispatchTyped(Operation::AccountConnected->event(
				'Paperless account of user %s was connected to %s',
				['userId' => $this->userId, 'paperlessUrl' => $config->url],
			));
		}
	}

	public function getConfig(): Config {
		return new Config(
			$this->getConfigValue('url'),
			$this->getConfigValue('token'),
		);
	}

	private function getConfigValue(string $key): string {
		if ($this->userId === null) {
			return '';
		}
		return $this->userConfig->getValueString($this->userId, Application::APP_ID, $key);
	}
}
