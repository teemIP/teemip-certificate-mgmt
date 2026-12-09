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
 * Attributes computed by the module (name, validity) are read-only, in creation and in modification forms.
 * Certificates are created in memory only: no object is written in the database.
 */
class TipCertificateAttributeFlagsTest extends ItopDataTestCase
{
	private function GivenCertificate(): TipCertificate
	{
		/** @var TipCertificate $oCertificate */
		$oCertificate = MetaModel::NewObject('TipCertificate', [
			'status' => 'production',
			'certificate_type' => 'tls_server',
			'common_name' => 'shop.example.com',
		]);

		return $oCertificate;
	}

	/**
	 * @dataProvider ComputedAttributeProvider
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateSetInitialAttributesFlagsRequestedByCertificateMgmt
	 */
	public function testComputedAttributeIsReadOnlyAtCreation(string $sAttCode)
	{
		$iFlags = $this->GivenCertificate()->GetInitialStateAttributeFlags($sAttCode);

		$this->assertSame(OPT_ATT_READONLY, $iFlags & OPT_ATT_READONLY);
	}

	/**
	 * @dataProvider ComputedAttributeProvider
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::OnCertificateSetAttributesFlagsRequestedByCertificateMgmt
	 */
	public function testComputedAttributeIsReadOnlyInModification(string $sAttCode)
	{
		$iFlags = $this->GivenCertificate()->GetAttributeFlags($sAttCode);

		$this->assertSame(OPT_ATT_READONLY, $iFlags & OPT_ATT_READONLY);
	}

	public function ComputedAttributeProvider(): array
	{
		return [
			'name' => ['name'],
			'validity status' => ['validity_status'],
			'remaining days' => ['days_remaining'],
		];
	}

	/**
	 * Control: attributes entered by the user are not made read-only
	 *
	 * @dataProvider EnteredAttributeProvider
	 */
	public function testEnteredAttributeIsWritable(string $sAttCode)
	{
		$oCertificate = $this->GivenCertificate();

		$this->assertSame(0, $oCertificate->GetInitialStateAttributeFlags($sAttCode) & OPT_ATT_READONLY, 'At creation');
		$this->assertSame(0, $oCertificate->GetAttributeFlags($sAttCode) & OPT_ATT_READONLY, 'In modification');
	}

	public function EnteredAttributeProvider(): array
	{
		return [
			'common name' => ['common_name'],
			'end of validity' => ['valid_to'],
			'SHA-256 fingerprint' => ['fingerprint_sha256'],
		];
	}
}
