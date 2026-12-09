<?php
/*
 * @copyright   Copyright (C) 2010-2026 TeemIp
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

/**
 * Bootstrap of the PHPUnit tests of teemip-certificate-mgmt.
 *
 * As for Combodo extensions, tests run against an installed iTop / teemIP instance where the extension is installed:
 * this file loads the test autoloader of that instance. Its root is given by the ITOP_ROOT environment variable
 * (shell, PhpStorm run configuration, or a local phpunit.xml copied from phpunit.xml.dist).
 */

$sItopRoot = rtrim((string)getenv('ITOP_ROOT'), '/');
if ($sItopRoot === '') {
	fwrite(STDERR, "ITOP_ROOT is not set: give the root directory of the iTop instance where teemip-certificate-mgmt is installed.\n");
	exit(1);
}

$sTestDir = $sItopRoot.'/tests/php-unit-tests';
if (!is_file($sTestDir.'/unittestautoload.php')) {
	fwrite(STDERR, "ITOP_ROOT ($sItopRoot) is not the root of an iTop instance: $sTestDir/unittestautoload.php not found.\n");
	exit(1);
}
if (!is_file($sTestDir.'/vendor/autoload.php')) {
	fwrite(STDERR, "Test dependencies of iTop are not installed: run 'composer install' in $sTestDir.\n");
	exit(1);
}

require_once $sTestDir.'/unittestautoload.php';
