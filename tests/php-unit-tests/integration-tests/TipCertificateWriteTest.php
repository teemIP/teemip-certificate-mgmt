<?php
/*
 * @copyright   Copyright (C) 2010-2026 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

namespace TeemIp\TeemIp\Extension\CertificateManagement\Test\UnitTest\Integration;

use CMDBSource;
use Combodo\iTop\Test\UnitTest\ItopDataTestCase;
use CoreCannotSaveObjectException;
use Dict;
use MetaModel;
use TipCertificate;

/**
 * Behaviour of certificates when they are written in the database: computed values (EVENT_DB_COMPUTE_VALUES),
 * format checks (EVENT_DB_CHECK_TO_WRITE) and uniqueness rules.
 *
 * Objects are written in a transaction opened by ItopDataTestCase and rolled back at the end of each test:
 * nothing remains in the database of the instance.
 */
class TipCertificateWriteTest extends ItopDataTestCase
{
	const CREATE_TEST_ORG = true;
	const DAY = 86400;

	const FINGERPRINT_SHA256 = '3A7F0C9E5B21D84467A0BC19E2F58D3C6B04A9E71F2D85C30B6E49A1D7C2F805';
	const THUMBPRINT_SHA1 = '9F3B1C7A2E6D40B58C1A7E3F92D04B6C5A8E1F07';

	/**
	 * Certificate written in the database through DBInsert, so that event listeners run
	 *
	 * @param array $aValues values overriding the default ones
	 */
	private function GivenCertificateInDB(array $aValues = []): TipCertificate
	{
		$aValues = array_merge([
			'org_id' => $this->getTestOrgId(),
			'issuer_id' => $this->getTestOrgId(),
			'common_name' => 'shop.example.com',
			'certificate_type' => 'tls_server',
			'status' => 'production',
			'valid_from' => date('Y-m-d H:i:s', time() - 10 * static::DAY),
			'valid_to' => date('Y-m-d H:i:s', time() + 100 * static::DAY + 3600),
		], $aValues);

		/** @var TipCertificate $oCertificate */
		$oCertificate = $this->createObject('TipCertificate', $aValues);

		return $oCertificate;
	}

	/**
	 * Certificate as stored in the database
	 */
	private function ReloadCertificate(TipCertificate $oCertificate): TipCertificate
	{
		/** @var TipCertificate $oReloaded */
		$oReloaded = MetaModel::GetObject('TipCertificate', $oCertificate->GetKey(), true, true);

		return $oReloaded;
	}

	/**
	 * Write a value directly in the table of certificates, without any check, to simulate data written by a former version
	 */
	private function ForceValueInDB(TipCertificate $oCertificate, string $sAttCode, $value): void
	{
		$sTable = MetaModel::DBGetTable('TipCertificate');
		// Column name may differ from the attribute code (ex: fingerprint_sha256 is stored in 'fingerprint')
		$sColumn = MetaModel::GetAttributeDef('TipCertificate', $sAttCode)->GetSQLExpressions()[''];
		$sValue = is_null($value) ? 'NULL' : CMDBSource::Quote($value);
		CMDBSource::Query("UPDATE `$sTable` SET `$sColumn` = $sValue WHERE id = ".(int)$oCertificate->GetKey());
	}

	/*
	 * Computed values
	 */

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateComputeValuesRequestedByCertificateMgmt
	 */
	public function testInsertNormalizesIdentifiers()
	{
		$oCertificate = $this->GivenCertificateInDB([
			'fingerprint_sha256' => 'SHA256 Fingerprint='.strtolower(implode(':', str_split(static::FINGERPRINT_SHA256, 2))),
			'thumbprint_sha1' => implode(' ', str_split(strtolower(static::THUMBPRINT_SHA1), 2)),
			'serialnumber' => 'serial=00:0a:1b:2c',
		]);

		$oReloaded = $this->ReloadCertificate($oCertificate);
		$this->assertSame(static::FINGERPRINT_SHA256, $oReloaded->Get('fingerprint_sha256'));
		$this->assertSame(static::THUMBPRINT_SHA1, $oReloaded->Get('thumbprint_sha1'));
		$this->assertSame('A1B2C', $oReloaded->Get('serialnumber'));
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateComputeValuesRequestedByCertificateMgmt
	 */
	public function testInsertComputesName()
	{
		$oCertificate = $this->GivenCertificateInDB([
			'common_name' => 'shop.example.com',
			'valid_from' => '2026-11-20 08:14:32',
		]);

		$sIssuerName = MetaModel::GetObject('Organization', $this->getTestOrgId(), true, true)->GetName();
		$this->assertSame('shop.example.com - '.$sIssuerName.' - 2026-11-20', $this->ReloadCertificate($oCertificate)->Get('name'));
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateComputeValuesRequestedByCertificateMgmt
	 */
	public function testUpdateRecomputesName()
	{
		$oCertificate = $this->GivenCertificateInDB(['valid_from' => '2026-11-20 08:14:32']);

		$oCertificate->Set('common_name', 'www.example.com');
		$oCertificate->DBUpdate();

		$this->assertStringStartsWith('www.example.com - ', $this->ReloadCertificate($oCertificate)->Get('name'));
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateComputeValuesRequestedByCertificateMgmt
	 */
	public function testInsertComputesValidity()
	{
		$oCertificate = $this->GivenCertificateInDB([
			'valid_to' => date('Y-m-d H:i:s', time() + 100 * static::DAY + 3600),
		]);

		$oReloaded = $this->ReloadCertificate($oCertificate);
		$this->assertSame('valid', $oReloaded->Get('validity_status'));
		$this->assertSame(100, (int)$oReloaded->Get('days_remaining'));
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateComputeValuesRequestedByCertificateMgmt
	 */
	public function testUpdateRecomputesValidity()
	{
		$oCertificate = $this->GivenCertificateInDB();

		$oCertificate->Set('valid_to', date('Y-m-d H:i:s', time() - 3600));
		$oCertificate->DBUpdate();

		$oReloaded = $this->ReloadCertificate($oCertificate);
		$this->assertSame('expired', $oReloaded->Get('validity_status'));
		$this->assertSame(-1, (int)$oReloaded->Get('days_remaining'));
	}

	/**
	 * Validity is frozen for lifecycle statuses not listed in the settings (obsolete by default)
	 *
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateComputeValuesRequestedByCertificateMgmt
	 */
	public function testValidityIsFrozenWhenCertificateIsObsolete()
	{
		$oCertificate = $this->GivenCertificateInDB();

		$oCertificate->Set('status', 'obsolete');
		$oCertificate->Set('valid_to', date('Y-m-d H:i:s', time() - 3600));
		$oCertificate->DBUpdate();

		$oReloaded = $this->ReloadCertificate($oCertificate);
		$this->assertSame('valid', $oReloaded->Get('validity_status'));
		$this->assertSame(100, (int)$oReloaded->Get('days_remaining'));
	}

	/*
	 * Format checks
	 */

	/**
	 * @dataProvider InvalidIdentifierProvider
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateCheckToWriteRequestedByCertificateMgmt
	 */
	public function testInsertWithInvalidIdentifierIsRefused(string $sAttCode, string $sValue, string $sNormalizedValue)
	{
		try {
			$this->GivenCertificateInDB([$sAttCode => $sValue]);
			$this->fail('Certificate with an invalid '.$sAttCode.' has been written');
		}
		catch (CoreCannotSaveObjectException $e) {
			$this->assertStringContainsString(Dict::Format('Class:TipCertificate/Error:'.$sAttCode.'_format', $sNormalizedValue), $e->getMessage());
		}
	}

	public function InvalidIdentifierProvider(): array
	{
		return [
			'SHA-256 fingerprint too short' => ['fingerprint_sha256', 'ab:cd:ef', 'ABCDEF'],
			'SHA-1 thumbprint given as SHA-256 fingerprint' => ['fingerprint_sha256', self::THUMBPRINT_SHA1, self::THUMBPRINT_SHA1],
			'SHA-256 fingerprint given as SHA-1 thumbprint' => ['thumbprint_sha1', self::FINGERPRINT_SHA256, self::FINGERPRINT_SHA256],
			'serial number not hexadecimal' => ['serialnumber', '0A:1G', 'A1G'],
		];
	}

	/**
	 * Only modified identifiers are checked: an invalid value written by a former version does not prevent other changes
	 *
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateCheckToWriteRequestedByCertificateMgmt
	 */
	public function testInvalidLegacyIdentifierDoesNotPreventOtherChanges()
	{
		$oCertificate = $this->GivenCertificateInDB();
		$this->ForceValueInDB($oCertificate, 'fingerprint_sha256', 'ABCDEF');

		$oLegacy = $this->ReloadCertificate($oCertificate);
		$oLegacy->Set('description', 'Renewed by the web team');
		$oLegacy->DBUpdate();

		$oReloaded = $this->ReloadCertificate($oCertificate);
		$this->assertSame('Renewed by the web team', $oReloaded->Get('description'));
		$this->assertSame('ABCDEF', $oReloaded->Get('fingerprint_sha256'));
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateCheckToWriteRequestedByCertificateMgmt
	 */
	public function testInvalidLegacyIdentifierIsCheckedWhenModified()
	{
		$oCertificate = $this->GivenCertificateInDB();
		$this->ForceValueInDB($oCertificate, 'fingerprint_sha256', 'ABCDEF');

		$oLegacy = $this->ReloadCertificate($oCertificate);
		$oLegacy->Set('fingerprint_sha256', 'ABCDEF01');

		$this->expectException(CoreCannotSaveObjectException::class);
		$oLegacy->DBUpdate();
	}

	/*
	 * Uniqueness rules
	 */

	/**
	 * Identifiers are normalized before uniqueness rules are checked: the same fingerprint in another format is a duplicate
	 *
	 * @dataProvider UniqueIdentifierProvider
	 */
	public function testDuplicateIdentifierIsRefused(string $sAttCode, string $sValue, string $sSameValueInAnotherFormat)
	{
		$this->GivenCertificateInDB([$sAttCode => $sValue]);

		$this->expectException(CoreCannotSaveObjectException::class);
		$this->GivenCertificateInDB([
			'common_name' => 'other.example.com',
			$sAttCode => $sSameValueInAnotherFormat,
		]);
	}

	public function UniqueIdentifierProvider(): array
	{
		return [
			'SHA-256 fingerprint' => ['fingerprint_sha256', self::FINGERPRINT_SHA256, strtolower(implode(':', str_split(self::FINGERPRINT_SHA256, 2)))],
			'SHA-1 thumbprint' => ['thumbprint_sha1', self::THUMBPRINT_SHA1, strtolower(self::THUMBPRINT_SHA1)],
		];
	}

	/**
	 * Rule issuer_serialnumber is not blocking: the duplicate is written, with a warning.
	 * Serial numbers are normalized before the rule is checked (leading zeros are not significant).
	 */
	public function testDuplicateSerialNumberOfTheSameIssuerIsAWarning()
	{
		$this->GivenCertificateInDB(['serialnumber' => '0A1B2C']);

		$oCertificate = $this->GivenCertificateInDB([
			'common_name' => 'other.example.com',
			'serialnumber' => '00:0a:1b:2c',
		]);

		$this->assertGreaterThan(0, $oCertificate->GetKey());
		$this->assertNotEmpty($oCertificate->GetCheckWarnings(), 'Warning about the duplicate serial number');
	}

	public function testSerialNumberUsedOnceRaisesNoWarning()
	{
		$oCertificate = $this->GivenCertificateInDB(['serialnumber' => '0A1B2C']);

		$this->assertEmpty($oCertificate->GetCheckWarnings());
	}

	public function testCertificatesWithoutIdentifiersAreNotDuplicates()
	{
		$this->GivenCertificateInDB(['common_name' => 'shop.example.com']);
		$oCertificate = $this->GivenCertificateInDB(['common_name' => 'www.example.com']);

		$this->assertGreaterThan(0, $oCertificate->GetKey());
	}

	public function testSameSerialNumberFromAnotherIssuerIsNotADuplicate()
	{
		$iOtherIssuerId = $this->GivenObjectInDB('Organization', ['name' => 'UnitTestOtherIssuer']);
		$this->GivenCertificateInDB(['serialnumber' => '0A1B2C']);

		$oCertificate = $this->GivenCertificateInDB([
			'issuer_id' => $iOtherIssuerId,
			'serialnumber' => '0A1B2C',
		]);

		$this->assertEmpty($oCertificate->GetCheckWarnings());
	}

	public function testCertificateIsLinkedOnlyOnceToTheSameCI()
	{
		$oCertificate = $this->GivenCertificateInDB();
		$oServer = $this->createObject('Server', [
			'org_id' => $this->getTestOrgId(),
			'name' => 'UnitTestServer',
		]);
		$aLink = [
			'tipcertificate_id' => $oCertificate->GetKey(),
			'functionalci_id' => $oServer->GetKey(),
		];
		$this->createObject('lnkTipCertificateToFunctionalCI', $aLink);

		$this->expectException(CoreCannotSaveObjectException::class);
		$this->createObject('lnkTipCertificateToFunctionalCI', $aLink);
	}
}
