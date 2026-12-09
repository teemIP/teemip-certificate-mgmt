<?php
/*
 * @copyright   Copyright (C) 2010-2026 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

namespace TeemIp\TeemIp\Extension\CertificateManagement\Test\UnitTest\Integration;

use CMDBSource;
use Combodo\iTop\Test\UnitTest\ItopDataTestCase;
use MetaModel;
use TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity;
use TipCertificate;

/**
 * Daily update of the validity of certificates stored in the database.
 *
 * Objects are written in a transaction opened by ItopDataTestCase and rolled back at the end of each test:
 * nothing remains in the database of the instance. The process also goes through the certificates already present in
 * the instance (sample data for instance): assertions are only made on the certificates created by the tests.
 */
class UpdateCertificatesValidityProcessTest extends ItopDataTestCase
{
	const CREATE_TEST_ORG = true;
	const MODULE_CODE = 'teemip-certificate-mgmt';
	const FUNCTION_CODE = 'certificate_validity';
	const DAY = 86400;
	const RESULT_PATTERN = '/^(\d+) certificate\(s\) checked, (\d+) updated, (\d+) error\(s\)\.$/';

	/** Module setting found in the configuration before the test, restored after it */
	private $aInitialModuleSetting;

	protected function setUp(): void
	{
		parent::setUp();
		$this->aInitialModuleSetting = MetaModel::GetConfig()->GetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE);
		$this->GivenModuleSetting([]);
	}

	protected function tearDown(): void
	{
		MetaModel::GetConfig()->SetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE, $this->aInitialModuleSetting);
		parent::tearDown();
	}

	/**
	 * Default settings of the module, overridden by the given ones
	 */
	private function GivenModuleSetting(array $aSettings): void
	{
		MetaModel::GetConfig()->SetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE, array_merge([
			'enabled' => true,
			'debug' => false,
			'time' => '00:30',
			'status_list' => ['implementation', 'production', 'decommissioning'],
			'expiring_threshold' => 30,
			'expiring_threshold_ca' => 90,
		], $aSettings));
	}

	/**
	 * Certificate expiring in 10 days, whose validity values stored in the database are outdated,
	 * as if they had been computed 100 days ago
	 */
	private function GivenCertificateWithOutdatedValidity(string $sStatus, string $sCommonName): TipCertificate
	{
		/** @var TipCertificate $oCertificate */
		$oCertificate = $this->createObject('TipCertificate', [
			'org_id' => $this->getTestOrgId(),
			'issuer_id' => $this->getTestOrgId(),
			'common_name' => $sCommonName,
			'status' => $sStatus,
			'valid_from' => date('Y-m-d H:i:s', time() - 300 * static::DAY),
			'valid_to' => date('Y-m-d H:i:s', time() + 10 * static::DAY + 3600),
		]);

		$sTable = MetaModel::DBGetTable('TipCertificate');
		CMDBSource::Query("UPDATE `$sTable` SET validity_status = 'valid', days_remaining = 110 WHERE id = ".(int)$oCertificate->GetKey());

		return $oCertificate;
	}

	private function ReloadCertificate(TipCertificate $oCertificate): TipCertificate
	{
		/** @var TipCertificate $oReloaded */
		$oReloaded = MetaModel::GetObject('TipCertificate', $oCertificate->GetKey(), true, true);

		return $oReloaded;
	}

	/**
	 * @return int[] [checked, updated, errors] read from the result of the process
	 */
	private function ParseResult(string $sResult): array
	{
		$this->assertMatchesRegularExpression(static::RESULT_PATTERN, $sResult);
		preg_match(static::RESULT_PATTERN, $sResult, $aMatches);

		return [(int)$aMatches[1], (int)$aMatches[2], (int)$aMatches[3]];
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity::Process
	 */
	public function testProcessUpdatesOutdatedValidity()
	{
		$oCertificate = $this->GivenCertificateWithOutdatedValidity('production', 'shop.example.com');

		$sResult = (new UpdateCertificatesValidity())->Process(time() + 60);

		$oReloaded = $this->ReloadCertificate($oCertificate);
		$this->assertSame('expiring', $oReloaded->Get('validity_status'));
		$this->assertSame(10, (int)$oReloaded->Get('days_remaining'));
		[$iChecked, $iUpdated, $iErrors] = $this->ParseResult($sResult);
		$this->assertGreaterThanOrEqual(1, $iChecked);
		$this->assertGreaterThanOrEqual(1, $iUpdated);
		$this->assertSame(0, $iErrors);
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity::Process
	 */
	public function testProcessIgnoresStatusesNotInTheSettings()
	{
		$oObsolete = $this->GivenCertificateWithOutdatedValidity('obsolete', 'old.example.com');
		$oImplementation = $this->GivenCertificateWithOutdatedValidity('implementation', 'new.example.com');
		$this->GivenModuleSetting(['status_list' => ['production']]);

		(new UpdateCertificatesValidity())->Process(time() + 60);

		foreach ([$oObsolete, $oImplementation] as $oCertificate) {
			$oReloaded = $this->ReloadCertificate($oCertificate);
			$this->assertSame('valid', $oReloaded->Get('validity_status'), $oReloaded->Get('status'));
			$this->assertSame(110, (int)$oReloaded->Get('days_remaining'), $oReloaded->Get('status'));
		}
	}

	/**
	 * A second run updates nothing, as all certificates (those of the test and those of the instance) are up to date
	 *
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity::Process
	 */
	public function testProcessDoesNotUpdateUpToDateCertificates()
	{
		$this->GivenCertificateWithOutdatedValidity('production', 'shop.example.com');
		$oProcess = new UpdateCertificatesValidity();
		$oProcess->Process(time() + 60);

		[$iChecked, $iUpdated, $iErrors] = $this->ParseResult($oProcess->Process(time() + 60));

		$this->assertGreaterThanOrEqual(1, $iChecked);
		$this->assertSame(0, $iUpdated, 'Certificates updated by the second run');
		$this->assertSame(0, $iErrors);
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity::Process
	 */
	public function testProcessStopsAtTimeLimit()
	{
		$oCertificate = $this->GivenCertificateWithOutdatedValidity('production', 'shop.example.com');

		$sResult = (new UpdateCertificatesValidity())->Process(time() - 1);

		$this->assertSame('0 certificate(s) checked, 0 updated, 0 error(s).', $sResult);
		$this->assertSame('valid', $this->ReloadCertificate($oCertificate)->Get('validity_status'));
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity::Process
	 */
	public function testProcessDoesNothingWithoutStatusList()
	{
		$oCertificate = $this->GivenCertificateWithOutdatedValidity('production', 'shop.example.com');
		$this->GivenModuleSetting(['status_list' => []]);

		$sResult = (new UpdateCertificatesValidity())->Process(time() + 60);

		$this->assertStringStartsWith('No lifecycle status is configured', $sResult);
		$this->assertSame('valid', $this->ReloadCertificate($oCertificate)->Get('validity_status'));
	}
}
