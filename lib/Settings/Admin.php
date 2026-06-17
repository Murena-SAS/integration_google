<?php

namespace OCA\Google\Settings;

use OCA\Google\AppInfo\Application;
use OCP\AppFramework\Http\TemplateResponse;
use OCP\AppFramework\Services\IAppConfig;
use OCP\AppFramework\Services\IInitialState;
use OCP\Settings\ISettings;

class Admin implements ISettings {

	public function __construct(
		private IAppConfig $appConfig,
		private IInitialState $initialStateService,
	) {
	}

	/**
	 * @return TemplateResponse
	 */
	public function getForm(): TemplateResponse {
		$clientID = $this->appConfig->getAppValueString('client_id', lazy: true);
		$clientSecret = $this->appConfig->getAppValueString('client_secret', lazy: true);
		$usePopup = $this->appConfig->getAppValueString('use_popup', '0', lazy: true);
		$driveImportBatchSize = $this->appConfig->getAppValueString('drive_import_batch_size', (string)Application::DEFAULT_DRIVE_IMPORT_BATCH_SIZE_MB, lazy: true);
		if ((int)$driveImportBatchSize <= 0) {
			$driveImportBatchSize = (string)Application::DEFAULT_DRIVE_IMPORT_BATCH_SIZE_MB;
		}

		$adminConfig = [
			'client_id' => $clientID,
			'client_secret' => $clientSecret === '' ? $clientSecret : 'dummySecret',
			'use_popup' => ($usePopup === '1'),
			'drive_import_batch_size' => $driveImportBatchSize,
		];
		$this->initialStateService->provideInitialState('admin-config', $adminConfig);
		return new TemplateResponse(Application::APP_ID, 'adminSettings');
	}

	public function getSection(): string {
		return 'connected-accounts';
	}

	public function getPriority(): int {
		return 10;
	}
}
