<?php
/*
 * @copyright   Copyright (C) 2010-2026 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

namespace TeemIp\TeemIp\Extension\CertificateManagement\Hook;

use CMDBObject;
use CMDBObjectSet;
use CMDBSource;
use DateTime;
use DBObjectSearch;
use Exception;
use iScheduledProcess;
use MetaModel;

/**
 * Daily update of the validity status and of the remaining days of certificates,
 * as both change with time even if certificates are not modified.
 * Settings: 'certificate_validity' entry of module 'teemip-certificate-mgmt'.
 */
class UpdateCertificatesValidity implements iScheduledProcess
{
	const MODULE_CODE = 'teemip-certificate-mgmt';
	const FUNCTION_CODE = 'certificate_validity';
	const DEFAULT_TIME = '00:30';

	protected $bDebug = false;

	/**
	 * Read settings of the function, completed with default values
	 *
	 * @return array
	 */
	protected function GetSettings(): array
	{
		// Same defaults as the TipCertificate class, which is not loaded yet when this file is included
		$aDefaults = [
			'enabled' => true,
			'debug' => false,
			'time' => static::DEFAULT_TIME,
			'status_list' => ['implementation', 'production', 'decommissioning'],
			'expiring_threshold' => 30,
			'expiring_threshold_ca' => 90,
		];
		$aSettings = MetaModel::GetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE, []);
		$aSettings = array_merge($aDefaults, is_array($aSettings) ? $aSettings : []);
		$this->bDebug = (bool)$aSettings['debug'];

		return $aSettings;
	}

	/**
	 * Gives the exact time at which the process must be run next time: every day at the configured time
	 *
	 * @return \DateTime
	 * @throws \Exception
	 */
	public function GetNextOccurrence()
	{
		$aSettings = $this->GetSettings();
		$oNow = new DateTime();
		if (!$aSettings['enabled']) {
			return $oNow->modify('+1 day');
		}

		$sTime = trim((string)$aSettings['time']);
		if (!preg_match('/^([0-1]\d|2[0-3]):([0-5]\d)$/', $sTime, $aMatches)) {
			$sTime = static::DEFAULT_TIME;
			preg_match('/^(\d\d):(\d\d)$/', $sTime, $aMatches);
		}
		$oNext = clone $oNow;
		$oNext->setTime((int)$aMatches[1], (int)$aMatches[2]);
		if ($oNext <= $oNow) {
			$oNext->modify('+1 day');
		}

		return $oNext;
	}

	/**
	 * @inheritdoc
	 */
	public function Process($iUnixTimeLimit)
	{
		$aSettings = $this->GetSettings();
		if (!$aSettings['enabled']) {
			return 'Process being disabled for the time being, execution has not run.';
		}
		$aStatusList = (array)$aSettings['status_list'];
		if (empty($aStatusList)) {
			return 'No lifecycle status is configured for the computation of validity. Execution has not run.';
		}

		CMDBObject::SetTrackInfo('Automatic - Background task to update validity of certificates');
		CMDBObject::SetTrackOrigin('custom-extension');

		$sStatusList = implode(', ', array_map([CMDBSource::class, 'Quote'], $aStatusList));
		$oSet = new CMDBObjectSet(DBObjectSearch::FromOQL("SELECT TipCertificate WHERE status IN ($sStatusList)"));

		$iNow = time();
		$iChecked = 0;
		$iUpdated = 0;
		$iErrors = 0;
		while ((time() < $iUnixTimeLimit) && ($oCertificate = $oSet->Fetch())) {
			$iChecked++;
			try {
				if ($oCertificate->UpdateValidity($iNow, $aSettings)) {
					$oCertificate->DBUpdate();
					$iUpdated++;
					$this->Trace('Certificate '.$oCertificate->GetName().': '.$oCertificate->Get('validity_status').', '.$oCertificate->Get('days_remaining').' days remaining');
				}
			} catch (Exception $e) {
				$iErrors++;
				$this->Trace('Skipping certificate '.$oCertificate->GetKey().' as there was an exception! ('.$e->getMessage().')');
			}
		}

		return "$iChecked certificate(s) checked, $iUpdated updated, $iErrors error(s).";
	}

	/**
	 * @param string $sMessage
	 * @return void
	 */
	protected function Trace($sMessage)
	{
		if ($this->bDebug) {
			echo $sMessage."\n";
		}
	}
}
