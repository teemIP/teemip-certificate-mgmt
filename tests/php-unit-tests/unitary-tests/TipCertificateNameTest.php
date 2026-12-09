<?php
/*
 * @copyright   Copyright (C) 2010-2026 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

namespace TeemIp\TeemIp\Extension\CertificateManagement\Test\UnitTest\Unitary;

use Combodo\iTop\Test\UnitTest\ItopDataTestCase;
use DBObjectSearch;
use DBObjectSet;
use MetaModel;
use TipCertificate;

/**
 * Computation of the name of a certificate: "<CN> - <issuer> - <valid from date>".
 * Certificates are created in memory only; the issuer is an organization already present in the instance (read only).
 */
class TipCertificateNameTest extends ItopDataTestCase
{
	/**
	 * Any existing organization of the instance, used as issuer
	 */
	private function GetAnyOrganization(): \DBObject
	{
		$oSearch = DBObjectSearch::FromOQL('SELECT Organization');
		$oSearch->AllowAllData();
		$oSet = new DBObjectSet($oSearch, ['id' => true]);
		$oSet->SetLimit(1);
		$oOrganization = $oSet->Fetch();
		if (is_null($oOrganization)) {
			$this->markTestSkipped('No organization in the instance to be used as issuer');
		}

		return $oOrganization;
	}

	private function GivenCertificate(?string $sCommonName, ?int $iIssuerId, ?string $sValidFrom): TipCertificate
	{
		/** @var TipCertificate $oCertificate */
		$oCertificate = MetaModel::NewObject('TipCertificate');
		if (!is_null($sCommonName)) {
			$oCertificate->Set('common_name', $sCommonName);
		}
		if (!is_null($iIssuerId)) {
			$oCertificate->Set('issuer_id', $iIssuerId);
		}
		if (!is_null($sValidFrom)) {
			$oCertificate->Set('valid_from', $sValidFrom);
		}

		return $oCertificate;
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::ComputeName
	 */
	public function testComputeName()
	{
		$oIssuer = $this->GetAnyOrganization();
		$oCertificate = $this->GivenCertificate('shop.example.com', $oIssuer->GetKey(), '2026-11-20 08:14:32');

		$this->assertSame('shop.example.com - '.$oIssuer->GetName().' - 2026-11-20', $oCertificate->ComputeName());
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::ComputeName
	 */
	public function testComputeNameTrimsCommonName()
	{
		$oIssuer = $this->GetAnyOrganization();
		$oCertificate = $this->GivenCertificate('  shop.example.com  ', $oIssuer->GetKey(), '2026-11-20 08:14:32');

		$this->assertSame('shop.example.com - '.$oIssuer->GetName().' - 2026-11-20', $oCertificate->ComputeName());
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::ComputeName
	 */
	public function testComputeNameIsTruncatedToTheSizeOfTheName()
	{
		$oIssuer = $this->GetAnyOrganization();
		$oCertificate = $this->GivenCertificate(str_repeat('é', 300), $oIssuer->GetKey(), '2026-11-20 08:14:32');

		$sName = $oCertificate->ComputeName();

		$this->assertSame(255, mb_strlen($sName));
		$this->assertSame(str_repeat('é', 255), $sName);
	}

	/**
	 * @dataProvider IncompleteCertificateProvider
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::ComputeName
	 */
	public function testComputeNameIsNullWhenAPartIsMissing(?string $sCommonName, bool $bWithIssuer, ?string $sValidFrom)
	{
		$iIssuerId = $bWithIssuer ? $this->GetAnyOrganization()->GetKey() : null;
		$oCertificate = $this->GivenCertificate($sCommonName, $iIssuerId, $sValidFrom);

		$this->assertNull($oCertificate->ComputeName());
	}

	public function IncompleteCertificateProvider(): array
	{
		return [
			'no common name' => [null, true, '2026-11-20 08:14:32'],
			'blank common name' => ['   ', true, '2026-11-20 08:14:32'],
			'no issuer' => ['shop.example.com', false, '2026-11-20 08:14:32'],
			'no start of validity' => ['shop.example.com', true, null],
		];
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::ComputeName
	 */
	public function testComputeNameIsNullWhenIssuerDoesNotExist()
	{
		$oCertificate = $this->GivenCertificate('shop.example.com', 999999999, '2026-11-20 08:14:32');

		$this->assertNull($oCertificate->ComputeName());
	}
}
