<?php
/*
 * @copyright   Copyright (C) 2010-2026 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

namespace TeemIp\TeemIp\Extension\CertificateManagement\Test\UnitTest\Unitary;

use Combodo\iTop\Test\UnitTest\ItopDataTestCase;
use TipCertificate;

/**
 * Normalization of hexadecimal identifiers (fingerprint, thumbprint, serial number) and their expected formats.
 * No object is written in the database.
 */
class TipCertificateNormalizationTest extends ItopDataTestCase
{
	/**
	 * @dataProvider NormalizeHexIdentifierProvider
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Model\_TipCertificate::NormalizeHexIdentifier
	 */
	public function testNormalizeHexIdentifier(?string $sValue, bool $bTrimLeadingZeros, string $sExpected)
	{
		$this->assertSame($sExpected, TipCertificate::NormalizeHexIdentifier($sValue, $bTrimLeadingZeros));
	}

	public function NormalizeHexIdentifierProvider(): array
	{
		return [
			'null' => [null, false, ''],
			'empty' => ['', false, ''],
			'blanks only' => ['   ', false, ''],
			'already normalized' => ['ABCDEF0123', false, 'ABCDEF0123'],
			'lower case' => ['abcdef0123', false, 'ABCDEF0123'],
			'colons' => ['ab:cd:ef:01:23', false, 'ABCDEF0123'],
			'spaces' => ['ab cd ef 01 23', false, 'ABCDEF0123'],
			'dashes' => ['ab-cd-ef-01-23', false, 'ABCDEF0123'],
			'mixed separators and surrounding blanks' => ['  ab:cd ef-01 23  ', false, 'ABCDEF0123'],
			'openssl fingerprint output' => ['SHA256 Fingerprint=AB:CD:EF:01:23', false, 'ABCDEF0123'],
			'openssl serial output' => ['serial=00:0A:1b', true, 'A1B'],
			'keeps what follows the last equal sign' => ['a=b=cd:ef', false, 'CDEF'],
			'leading zeros kept for fingerprints' => ['00:0a:1b', false, '000A1B'],
			'leading zeros trimmed for serial numbers' => ['00:0a:1b', true, 'A1B'],
			'serial number made of zeros' => ['00:00', true, '0'],
			'serial number without leading zeros' => ['1a:7d:24', true, '1A7D24'],
		];
	}

	/**
	 * Normalized values of realistic certificates match the formats checked before writing
	 *
	 * @dataProvider HexFormatProvider
	 */
	public function testNormalizedValuesMatchHexFormats(string $sAttCode, string $sRawValue, bool $bTrimLeadingZeros)
	{
		$sValue = TipCertificate::NormalizeHexIdentifier($sRawValue, $bTrimLeadingZeros);
		$this->assertMatchesRegularExpression(TipCertificate::HEX_FORMATS[$sAttCode], $sValue);
	}

	public function HexFormatProvider(): array
	{
		return [
			'SHA-256 fingerprint from openssl' => [
				'fingerprint_sha256',
				'SHA256 Fingerprint=5F:3F:60:39:8B:54:8D:9B:F3:B9:10:05:58:D5:5F:0C:19:CF:42:3E:3A:74:92:39:DF:1B:92:6A:82:41:84:6C',
				false,
			],
			'SHA-1 thumbprint from Windows' => ['thumbprint_sha1', '49 d1 f2 ac bc 0a 0f 0f fb 64 18 8e 2b ce 51 6f 75 7c 0d 0d', false],
			'serial number with leading zero' => ['serialnumber', '05:40:b2:85:21:e7:a5:c2:20:9a:9d:19:96:3c:c1:2d:ad:40', true],
		];
	}

	/**
	 * @dataProvider InvalidHexFormatProvider
	 */
	public function testInvalidValuesDoNotMatchHexFormats(string $sAttCode, string $sRawValue)
	{
		$sValue = TipCertificate::NormalizeHexIdentifier($sRawValue, $sAttCode === 'serialnumber');
		$this->assertDoesNotMatchRegularExpression(TipCertificate::HEX_FORMATS[$sAttCode], $sValue);
	}

	public function InvalidHexFormatProvider(): array
	{
		return [
			'SHA-256 fingerprint too short' => ['fingerprint_sha256', 'AB:CD:EF'],
			'SHA-256 fingerprint given instead of a SHA-1 thumbprint' => ['thumbprint_sha1', str_repeat('AB', 32)],
			'SHA-1 thumbprint given instead of a SHA-256 fingerprint' => ['fingerprint_sha256', str_repeat('AB', 20)],
			'non hexadecimal character' => ['serialnumber', '0A:1G'],
		];
	}
}
