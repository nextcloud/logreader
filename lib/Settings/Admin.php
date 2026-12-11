<?php

/**
 * SPDX-FileCopyrightText: 2016 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\LogReader\Settings;

use OCA\LogReader\AuditLog\AuditEventFactory;
use OCA\LogReader\AuditLog\Operation;
use OCA\LogReader\Service\SettingsService;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\AppFramework\Services\IInitialState;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\Settings\IDelegatedSettings;
use OCP\Util;

/**
 * @psalm-api
 */
class Admin implements IDelegatedSettings {

	public function __construct(
		private readonly string $appName,
		private readonly IInitialState $initialState,
		private readonly SettingsService $settingsService,
		private readonly IEventDispatcher $eventDispatcher,
	) {
	}

	/**
	 * @return TemplateResponse
	 */
	#[\Override]
	public function getForm() {
		Util::addScript($this->appName, 'logreader-main');
		Util::addStyle($this->appName, 'logreader-main');

		$this->initialState->provideInitialState('settings', $this->settingsService->getAppSettings());

		// Logged once per page load; searching and loading entries happen too often to log each request
		$this->eventDispatcher->dispatchTyped(AuditEventFactory::create(Operation::ViewerOpened, 'Log reader opened'));

		return new TemplateResponse($this->appName, 'index');
	}

	/**
	 * @return string the section ID, e.g. 'sharing'
	 */
	#[\Override]
	public function getSection() {
		return 'logging';
	}

	/**
	 * @return int whether the form should be rather on the top or bottom of
	 *             the admin section. The forms are arranged in ascending order of the
	 *             priority values. It is required to return a value between 0 and 100.
	 *
	 * E.g.: 70
	 */
	#[\Override]
	public function getPriority() {
		return 90;
	}

	#[\Override]
	public function getName(): ?string {
		return null;
	}

	#[\Override]
	public function getAuthorizedAppConfig(): array {
		return [];
	}
}
