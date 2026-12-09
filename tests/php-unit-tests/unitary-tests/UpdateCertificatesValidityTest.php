<?php
/*
 * @copyright   Copyright (C) 2010-2026 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

namespace TeemIp\TeemIp\Extension\CertificateManagement\Test\UnitTest\Unitary;

use Combodo\iTop\Test\UnitTest\ItopDataTestCase;
use DateTime;
use MetaModel;
use TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity;

/**
 * Scheduling of the daily update of certificates validity.
 * Process() is only run when disabled: no object is read or written in the database.
 */
class UpdateCertificatesValidityTest extends ItopDataTestCase
{
	const MODULE_CODE = 'teemip-certificate-mgmt';
	const FUNCTION_CODE = 'certificate_validity';

	/** Module setting found in the configuration before the test, restored after it */
	private $aInitialModuleSetting;

	protected function setUp(): void
	{
		parent::setUp();
		$this->aInitialModuleSetting = MetaModel::GetConfig()->GetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE);
	}

	protected function tearDown(): void
	{
		MetaModel::GetConfig()->SetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE, $this->aInitialModuleSetting);
		parent::tearDown();
	}

	private function GivenModuleSetting(array $aSetting): void
	{
		MetaModel::GetConfig()->SetModuleSetting(static::MODULE_CODE, static::FUNCTION_CODE, $aSetting);
	}

	/**
	 * Next run is at the expected time of day, within one day
	 */
	private function AssertNextOccurrenceAt(string $sExpectedTime, DateTime $oBefore, DateTime $oNext): void
	{
		$this->assertSame($sExpectedTime, $oNext->format('H:i'), 'Time of the next run');
		$this->assertSame('00', $oNext->format('s'), 'Next run starts at the beginning of the minute');
		$this->assertGreaterThan($oBefore->getTimestamp(), $oNext->getTimestamp(), 'Next run is in the future');
		$oOneDayLater = (clone $oBefore)->modify('+1 day');
		$this->assertLessThanOrEqual($oOneDayLater->getTimestamp(), $oNext->getTimestamp(), 'Next run is within one day');
	}

	/**
	 * @dataProvider ConfiguredTimeProvider
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity::GetNextOccurrence
	 */
	public function testGetNextOccurrenceAtConfiguredTime(string $sTime)
	{
		$this->GivenModuleSetting(['enabled' => true, 'time' => $sTime]);
		$oBefore = new DateTime();

		$oNext = (new UpdateCertificatesValidity())->GetNextOccurrence();

		$this->AssertNextOccurrenceAt($sTime, $oBefore, $oNext);
	}

	public function ConfiguredTimeProvider(): array
	{
		return [
			'default time' => ['00:30'],
			'early morning' => ['06:05'],
			'last minute of the day' => ['23:59'],
		];
	}

	/**
	 * Next run is today if the configured time is still to come, tomorrow otherwise
	 *
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity::GetNextOccurrence
	 */
	public function testGetNextOccurrenceIsTodayOrTomorrow()
	{
		$oBefore = new DateTime();
		$oInOneHour = (clone $oBefore)->modify('+1 hour');
		$this->GivenModuleSetting(['enabled' => true, 'time' => $oInOneHour->format('H:i')]);

		$oNext = (new UpdateCertificatesValidity())->GetNextOccurrence();

		// One hour from now in the same day if possible, else the same time tomorrow (when run after 23:00)
		$this->assertSame($oInOneHour->format('Y-m-d H:i'), $oNext->format('Y-m-d H:i'));
	}

	/**
	 * @dataProvider InvalidTimeProvider
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity::GetNextOccurrence
	 */
	public function testGetNextOccurrenceFallsBackToDefaultTime(string $sTime)
	{
		$this->GivenModuleSetting(['enabled' => true, 'time' => $sTime]);
		$oBefore = new DateTime();

		$oNext = (new UpdateCertificatesValidity())->GetNextOccurrence();

		$this->AssertNextOccurrenceAt(UpdateCertificatesValidity::DEFAULT_TIME, $oBefore, $oNext);
	}

	public function InvalidTimeProvider(): array
	{
		return [
			'empty' => [''],
			'not a time' => ['midnight'],
			'hour out of range' => ['24:00'],
			'minutes out of range' => ['12:60'],
			'missing leading zero' => ['6:05'],
		];
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity::GetNextOccurrence
	 */
	public function testGetNextOccurrenceWhenDisabledIsOneDayLater()
	{
		$this->GivenModuleSetting(['enabled' => false, 'time' => '00:30']);
		$oBefore = new DateTime();

		$oNext = (new UpdateCertificatesValidity())->GetNextOccurrence();

		// Same time tomorrow (not 86400 s, to stay true on daylight saving time changes)
		$oOneDayLater = (clone $oBefore)->modify('+1 day');
		$this->assertEqualsWithDelta($oOneDayLater->getTimestamp(), $oNext->getTimestamp(), 60);
	}

	/**
	 * @covers \TeemIp\TeemIp\Extension\CertificateManagement\Hook\UpdateCertificatesValidity::Process
	 */
	public function testProcessDoesNothingWhenDisabled()
	{
		$this->GivenModuleSetting(['enabled' => false]);

		$sReport = (new UpdateCertificatesValidity())->Process(time() + 60);

		$this->assertSame('Process being disabled for the time being, execution has not run.', $sReport);
	}
}
