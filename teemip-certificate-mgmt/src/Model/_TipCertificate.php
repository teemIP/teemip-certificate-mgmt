<?php
/*
 * @copyright   Copyright (C) 2010-2026 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

namespace TeemIp\TeemIp\Extension\CertificateManagement\Model;

use Combodo\iTop\Service\Events\EventData;
use Dict;
use FunctionalCI;
use MetaModel;

class _TipCertificate extends FunctionalCI
{
	const MODULE_CODE = 'teemip-certificate-mgmt';
	const VALIDITY_FUNCTION_CODE = 'certificate_validity';
	const DEFAULT_VALIDITY_SETTINGS = [
		'enabled' => true,
		'debug' => false,
		'time' => '00:30',
		'status_list' => ['implementation', 'production', 'decommissioning'],
		'expiring_threshold' => 30,
		'expiring_threshold_ca' => 90,
	];
	const CA_CERTIFICATE_TYPES = ['root_ca', 'intermediate_ca'];

	/**
	 * Expected format of the hexadecimal identifiers, once normalized
	 */
	const HEX_FORMATS = [
		'fingerprint_sha256' => '/^[0-9A-F]{64}$/',
		'thumbprint_sha1' => '/^[0-9A-F]{40}$/',
		'serialnumber' => '/^[0-9A-F]+$/',
	];

	/**
	 * Normalize an hexadecimal identifier (fingerprint, thumbprint, serial number) so that it can be compared:
	 *  - keep only what follows the last '=' (allows pasting openssl outputs like "SHA256 Fingerprint=AB:CD:..." or "serial=0A1B")
	 *  - remove separators (colons, spaces, dashes)
	 *  - upper case
	 *
	 * @param string|null $sValue
	 * @param bool $bTrimLeadingZeros true for serial numbers, as leading zeros are not significant (ex: 00:A1:...)
	 *
	 * @return string
	 */
	public static function NormalizeHexIdentifier(?string $sValue, bool $bTrimLeadingZeros = false): string
	{
		$sValue = trim($sValue ?? '');
		if ($sValue === '') {
			return '';
		}
		$iPos = strrpos($sValue, '=');
		if ($iPos !== false) {
			$sValue = substr($sValue, $iPos + 1);
		}
		$sValue = strtoupper(preg_replace('/[\s:\-]/', '', $sValue));
		if ($bTrimLeadingZeros && ($sValue !== '')) {
			$sValue = ltrim($sValue, '0');
			if ($sValue === '') {
				$sValue = '0';
			}
		}

		return $sValue;
	}

	/**
	 * Settings of the validity computation, completed with default values
	 *
	 * @return array
	 */
	public static function GetValiditySettings(): array
	{
		$aSettings = MetaModel::GetModuleSetting(static::MODULE_CODE, static::VALIDITY_FUNCTION_CODE, []);

		return array_merge(static::DEFAULT_VALIDITY_SETTINGS, is_array($aSettings) ? $aSettings : []);
	}

	/**
	 * Tells if validity has to be computed, according to the lifecycle status of the certificate
	 *
	 * @param array|null $aSettings
	 * @return bool
	 */
	public function IsValidityToBeComputed(?array $aSettings = null): bool
	{
		$aSettings = $aSettings ?? static::GetValiditySettings();

		return in_array($this->Get('status'), (array)$aSettings['status_list'], true);
	}

	/**
	 * Compute validity status and remaining days from the validity period
	 *
	 * @param int|null $iNow Unix time of reference (now by default)
	 * @param array|null $aSettings
	 * @return array [validity_status, days_remaining], both null if the end of validity is not known
	 */
	public function ComputeValidity(?int $iNow = null, ?array $aSettings = null): array
	{
		$sValidTo = $this->Get('valid_to') ?? '';
		$iValidTo = ($sValidTo !== '') ? strtotime($sValidTo) : false;
		if ($iValidTo === false) {
			return [null, null];
		}
		$iNow = $iNow ?? time();
		$aSettings = $aSettings ?? static::GetValiditySettings();
		$iThreshold = (int)(in_array($this->Get('certificate_type'), static::CA_CERTIFICATE_TYPES, true) ? $aSettings['expiring_threshold_ca'] : $aSettings['expiring_threshold']);

		$iSecondsRemaining = $iValidTo - $iNow;
		$iDaysRemaining = (int)floor($iSecondsRemaining / 86400);

		$sValidFrom = $this->Get('valid_from') ?? '';
		$iValidFrom = ($sValidFrom !== '') ? strtotime($sValidFrom) : false;
		if ($iSecondsRemaining <= 0) {
			$sStatus = 'expired';
		} elseif (($iValidFrom !== false) && ($iNow < $iValidFrom)) {
			$sStatus = 'not_yet_valid';
		} elseif ($iSecondsRemaining <= $iThreshold * 86400) {
			$sStatus = 'expiring';
		} else {
			$sStatus = 'valid';
		}

		return [$sStatus, $iDaysRemaining];
	}

	/**
	 * Set validity status and remaining days if they changed
	 *
	 * @param int|null $iNow
	 * @param array|null $aSettings
	 * @return bool true if one of the values changed
	 * @throws \CoreException
	 */
	public function UpdateValidity(?int $iNow = null, ?array $aSettings = null): bool
	{
		[$sStatus, $iDaysRemaining] = $this->ComputeValidity($iNow, $aSettings);
		$bChanged = false;
		if ($sStatus !== $this->Get('validity_status')) {
			$this->Set('validity_status', $sStatus);
			$bChanged = true;
		}
		$iCurrentDays = $this->Get('days_remaining');
		if ($iDaysRemaining !== (is_null($iCurrentDays) || ($iCurrentDays === '') ? null : (int)$iCurrentDays)) {
			$this->Set('days_remaining', $iDaysRemaining);
			$bChanged = true;
		}

		return $bChanged;
	}

	/**
	 * Compute the name of the certificate: "<CN> - <issuer> - <valid from date>"
	 * The issuer is read with AllowAllData, as the issuing organization may be out of the user's silos
	 *
	 * @return string|null null if one of the attributes composing the name is not set yet
	 * @throws \CoreException
	 */
	public function ComputeName(): ?string
	{
		$sCommonName = trim($this->Get('common_name') ?? '');
		$iIssuerId = (int)$this->Get('issuer_id');
		$sValidFrom = $this->Get('valid_from') ?? '';
		if (($sCommonName === '') || ($iIssuerId <= 0) || ($sValidFrom === '')) {
			return null;
		}
		$oIssuer = MetaModel::GetObject('Organization', $iIssuerId, false, true);
		if (is_null($oIssuer)) {
			return null;
		}

		// Internal date format (Y-m-d), independent of the user's language
		$sName = $sCommonName.' - '.$oIssuer->GetName().' - '.substr($sValidFrom, 0, 10);

		return mb_substr($sName, 0, 255);
	}

	/**
	 * Handler for EVENT_DB_COMPUTE_VALUES event
	 * Runs before uniqueness rules are checked, so that comparisons are made on normalized values
	 *
	 * @param EventData $oEventData
	 * @return void
	 */
	public function OnCertificateComputeValuesRequestedByCertificateMgmt(EventData $oEventData): void
	{
		foreach (array_keys(self::HEX_FORMATS) as $sAttCode) {
			$sValue = $this->Get($sAttCode) ?? '';
			$sNormalized = static::NormalizeHexIdentifier($sValue, ($sAttCode === 'serialnumber'));
			if ($sNormalized !== $sValue) {
				$this->Set($sAttCode, $sNormalized);
			}
		}

		$sName = $this->ComputeName();
		if (!is_null($sName) && ($sName !== $this->Get('name'))) {
			$this->Set('name', $sName);
		}

		// Validity is frozen for lifecycle statuses that are not listed in the settings (obsolete by default)
		$aSettings = static::GetValiditySettings();
		if ($this->IsValidityToBeComputed($aSettings)) {
			$this->UpdateValidity(null, $aSettings);
		}
	}

	/**
	 * Handler for EVENT_DB_SET_INITIAL_ATTRIBUTES_FLAGS event
	 *
	 * @param EventData $oEventData
	 * @return void
	 */
	public function OnCertificateSetInitialAttributesFlagsRequestedByCertificateMgmt(EventData $oEventData): void
	{
		// Name and validity are computed
		foreach (['name', 'validity_status', 'days_remaining'] as $sAttCode) {
			$this->AddInitialAttributeFlags($sAttCode, OPT_ATT_READONLY);
		}
	}

	/**
	 * Handler for EVENT_DB_SET_ATTRIBUTES_FLAGS event
	 *
	 * @param EventData $oEventData
	 * @return void
	 */
	public function OnCertificateSetAttributesFlagsRequestedByCertificateMgmt(EventData $oEventData): void
	{
		// Name and validity are computed
		foreach (['name', 'validity_status', 'days_remaining'] as $sAttCode) {
			$this->AddAttributeFlags($sAttCode, OPT_ATT_READONLY);
		}
	}

	/**
	 * Handler for EVENT_DB_CHECK_TO_WRITE event
	 * Only attributes that have been modified are checked, so that legacy values do not prevent other changes
	 *
	 * @param EventData $oEventData
	 * @return void
	 */
	public function OnCertificateCheckToWriteRequestedByCertificateMgmt(EventData $oEventData): void
	{
		$aChanges = $this->ListChanges();
		foreach (self::HEX_FORMATS as $sAttCode => $sPattern) {
			if (!array_key_exists($sAttCode, $aChanges)) {
				continue;
			}
			$sValue = $this->Get($sAttCode) ?? '';
			if (($sValue !== '') && !preg_match($sPattern, $sValue)) {
				$this->AddCheckIssue(Dict::Format('Class:TipCertificate/Error:'.$sAttCode.'_format', $sValue));
			}
		}
	}
}
