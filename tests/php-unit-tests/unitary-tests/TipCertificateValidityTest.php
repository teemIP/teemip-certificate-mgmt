<?php
/*
 * @copyright   Copyright (C) 2010-2026 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

namespace TeemIp\TeemIp\Extension\CertificateManagement\Test\UnitTest\Unitary;

use Combodo\iTop\Test\UnitTest\ItopDataTestCase;
use MetaModel;
use TipCertificate;

/**
 * Computation of the validity status and of the remaining days of a certificate.
 * Certificates are created in memory only: no object is written in the database.
 */
class TipCertificateValidityTest extends ItopDataTestCase
{
	const MODULE_CODE = 'teemip-certificate-mgmt';
	const FUNCTION_CODE = 'certificate_validity';
	const DAY = 86400;

	/** Reference time of the tests: 2026-06-15 12:00:00 (local time zone, as the dates of the certificate) */
	private $iNow;
	/** Settings explicitly passed to the computation, independent of the configuration of the instance */
	private $aSettings = [
		'status_list' => ['implementation', 'production', 'decommissioning'],
		'expiring_threshold' => 30,
		'expiring_threshold_ca' => 90,
	];
	/** Module setting found in the configuration before the test, restored after it */
	private $aInitialModuleSetting;

	protected function setUp(): void
	{
		parent::setUp();
		$this->iNow = strtotime('2026-06-15 12:00:00');
		$this->aInitialModuleSetting = MetaModel::GetConfig()->GetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE);
	}

	protected function tearDown(): void
	{
		MetaModel::GetConfig()->SetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE, $this->aInitialModuleSetting);
		parent::tearDown();
	}

	/**
	 * Certificate in memory, with dates given as offsets in seconds from the reference time
	 */
	private function GivenCertificate(?int $iValidFromOffset, ?int $iValidToOffset, string $sType = 'tls_server', string $sStatus = 'production'): TipCertificate
	{
		/** @var TipCertificate $oCertificate */
		$oCertificate = MetaModel::NewObject('TipCertificate', [
			'status' => $sStatus,
			'certificate_type' => $sType,
			'common_name' => 'test.example.com',
		]);
		if (!is_null($iValidFromOffset)) {
			$oCertificate->Set('valid_from', date('Y-m-d H:i:s', $this->iNow + $iValidFromOffset));
		}
		if (!is_null($iValidToOffset)) {
			$oCertificate->Set('valid_to', date('Y-m-d H:i:s', $this->iNow + $iValidToOffset));
		}

		return $oCertificate;
	}

	/**
	 * @dataProvider ComputeValidityProvider
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::ComputeValidity
	 */
	public function testComputeValidity(?int $iValidFromOffset, ?int $iValidToOffset, string $sType, ?string $sExpectedStatus, ?int $iExpectedDays)
	{
		$oCertificate = $this->GivenCertificate($iValidFromOffset, $iValidToOffset, $sType);

		[$sStatus, $iDays] = $oCertificate->ComputeValidity($this->iNow, $this->aSettings);

		$this->assertSame($sExpectedStatus, $sStatus, 'Validity status');
		$this->assertSame($iExpectedDays, $iDays, 'Remaining days');
	}

	public function ComputeValidityProvider(): array
	{
		$iDay = static::DAY;

		return [
			'no end of validity' => [-10 * $iDay, null, 'tls_server', null, null],
			'valid, far from expiration' => [-10 * $iDay, 200 * $iDay, 'tls_server', 'valid', 200],
			'valid, no start of validity' => [null, 200 * $iDay, 'tls_server', 'valid', 200],
			'valid, one second above the threshold' => [-10 * $iDay, 30 * $iDay + 1, 'tls_server', 'valid', 30],
			'expiring, exactly at the threshold' => [-10 * $iDay, 30 * $iDay, 'tls_server', 'expiring', 30],
			'expiring, one second before the end' => [-10 * $iDay, 1, 'tls_server', 'expiring', 0],
			'expired, exactly at the end' => [-10 * $iDay, 0, 'tls_server', 'expired', 0],
			'expired, one second after the end' => [-10 * $iDay, -1, 'tls_server', 'expired', -1],
			'expired, ten days ago' => [-400 * $iDay, -10 * $iDay, 'tls_server', 'expired', -10],
			'not yet valid' => [$iDay, 400 * $iDay, 'tls_server', 'not_yet_valid', 400],
			'not yet valid takes precedence over expiring' => [$iDay, 10 * $iDay, 'tls_server', 'not_yet_valid', 10],
			'expired takes precedence over not yet valid' => [$iDay, -$iDay, 'tls_server', 'expired', -1],
			'server certificate at 60 days is valid' => [-10 * $iDay, 60 * $iDay, 'tls_server', 'valid', 60],
			'intermediate CA at 60 days is expiring' => [-10 * $iDay, 60 * $iDay, 'intermediate_ca', 'expiring', 60],
			'root CA at 90 days is expiring' => [-10 * $iDay, 90 * $iDay, 'root_ca', 'expiring', 90],
			'root CA at 91 days is valid' => [-10 * $iDay, 91 * $iDay, 'root_ca', 'valid', 91],
			'code signing certificate uses the standard threshold' => [-10 * $iDay, 60 * $iDay, 'code_signing', 'valid', 60],
		];
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::ComputeValidity
	 */
	public function testComputeValidityUsesThresholdsOfSettings()
	{
		$oCertificate = $this->GivenCertificate(-10 * static::DAY, 20 * static::DAY);
		$aSettings = array_merge($this->aSettings, ['expiring_threshold' => 10]);

		[$sStatus, $iDays] = $oCertificate->ComputeValidity($this->iNow, $aSettings);

		$this->assertSame('valid', $sStatus);
		$this->assertSame(20, $iDays);
	}

	/**
	 * @dataProvider IsValidityToBeComputedProvider
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::IsValidityToBeComputed
	 */
	public function testIsValidityToBeComputed(string $sStatus, array $aStatusList, bool $bExpected)
	{
		$oCertificate = $this->GivenCertificate(-10 * static::DAY, 200 * static::DAY, 'tls_server', $sStatus);
		$aSettings = array_merge($this->aSettings, ['status_list' => $aStatusList]);

		$this->assertSame($bExpected, $oCertificate->IsValidityToBeComputed($aSettings));
	}

	public function IsValidityToBeComputedProvider(): array
	{
		$aDefaultList = ['implementation', 'production', 'decommissioning'];

		return [
			'implementation, default list' => ['implementation', $aDefaultList, true],
			'production, default list' => ['production', $aDefaultList, true],
			'decommissioning, default list' => ['decommissioning', $aDefaultList, true],
			'obsolete, default list' => ['obsolete', $aDefaultList, false],
			'production, list restricted to production' => ['production', ['production'], true],
			'implementation, list restricted to production' => ['implementation', ['production'], false],
			'production, empty list' => ['production', [], false],
		];
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::UpdateValidity
	 */
	public function testUpdateValiditySetsValuesAndTellsWhenTheyChange()
	{
		$oCertificate = $this->GivenCertificate(-10 * static::DAY, 40 * static::DAY);

		$this->assertTrue($oCertificate->UpdateValidity($this->iNow, $this->aSettings), 'First computation changes the values');
		$this->assertSame('valid', $oCertificate->Get('validity_status'));
		$this->assertEquals(40, $oCertificate->Get('days_remaining'));

		$this->assertFalse($oCertificate->UpdateValidity($this->iNow, $this->aSettings), 'Same reference time: nothing changes');

		$this->assertTrue($oCertificate->UpdateValidity($this->iNow + static::DAY, $this->aSettings), 'One day later: remaining days change');
		$this->assertSame('valid', $oCertificate->Get('validity_status'));
		$this->assertEquals(39, $oCertificate->Get('days_remaining'));

		$this->assertTrue($oCertificate->UpdateValidity($this->iNow + 15 * static::DAY, $this->aSettings), '15 days later: certificate becomes expiring');
		$this->assertSame('expiring', $oCertificate->Get('validity_status'));
		$this->assertEquals(25, $oCertificate->Get('days_remaining'));
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::UpdateValidity
	 */
	public function testUpdateValidityResetsValuesWhenEndOfValidityIsRemoved()
	{
		$oCertificate = $this->GivenCertificate(-10 * static::DAY, 40 * static::DAY);
		$oCertificate->UpdateValidity($this->iNow, $this->aSettings);

		$oCertificate->Set('valid_to', null);

		$this->assertTrue($oCertificate->UpdateValidity($this->iNow, $this->aSettings));
		$this->assertEmpty($oCertificate->Get('validity_status'));
		$this->assertEmpty($oCertificate->Get('days_remaining'));
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::GetValiditySettings
	 */
	public function testGetValiditySettingsCompletesModuleSettingWithDefaults()
	{
		MetaModel::GetConfig()->SetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE, ['expiring_threshold' => 15]);

		$aSettings = TipCertificate::GetValiditySettings();

		$this->assertSame(15, $aSettings['expiring_threshold'], 'Value of the configuration');
		$this->assertSame(TipCertificate::DEFAULT_VALIDITY_SETTINGS['expiring_threshold_ca'], $aSettings['expiring_threshold_ca'], 'Default value');
		$this->assertSame(TipCertificate::DEFAULT_VALIDITY_SETTINGS['status_list'], $aSettings['status_list'], 'Default value');
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::GetValiditySettings
	 */
	public function testGetValiditySettingsIgnoresInvalidModuleSetting()
	{
		MetaModel::GetConfig()->SetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE, 'not an array');

		$this->assertSame(TipCertificate::DEFAULT_VALIDITY_SETTINGS, TipCertificate::GetValiditySettings());
	}
}
