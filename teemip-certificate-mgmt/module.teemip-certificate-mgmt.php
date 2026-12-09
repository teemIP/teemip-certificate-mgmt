<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

SetupWebPage::AddModule(
	__FILE__, // Path to the current file, all other file names are relative to the directory containing this file
	'teemip-certificate-mgmt/0.1.3',
	array(
		// Identification
		//
		'label' => 'Certificate Management',
		'category' => 'business',

		// Setup
		//
		'dependencies' => array(
			'itop-config-mgmt/3.3.0',
		),
		'mandatory' => false,
		'visible' => true,
		'installer' => 'CertificateManagementInstaller',

		// Components
		//
		'datamodel' => array(
			'vendor/autoload.php',
			'src/Hook/UpdateCertificatesValidity.php',
			'model.teemip-certificate-mgmt.php',
		),
		'webservice' => array(),
		'data.struct' => array(// add your 'structure' definition XML files here,
		),
		'data.sample' => array(
			'data/data.sample.TipCertificate.xml',
		),

		// Documentation
		//
		'doc.manual_setup' => '',
		'doc.more_information' => '',

		// Default settings
		//
		'settings' => array(
			'certificate_validity' => array(
				'enabled' => true,              // Daily update of validity status and remaining days
				'debug' => false,
				'time' => '00:30',              // Time of the daily update (hh:mm)
				'status_list' => array('implementation', 'production', 'decommissioning'),  // Lifecycle statuses for which validity is computed
				'expiring_threshold' => 30,     // Number of days before expiration from which a certificate is "expiring"
				'expiring_threshold_ca' => 90,  // Same, for root and intermediate CA certificates
			),
		),
	)
);

if (!class_exists('CertificateManagementInstaller')) {
	// Module installation handler
	//
	class CertificateManagementInstaller extends ModuleInstallerAPI
	{
		public static function BeforeWritingConfig(Config $oConfiguration)
		{
			// If you want to override/force some configuration values, do it here
			return $oConfiguration;
		}

		/**
		 * Handler called before creating or upgrading the database schema
		 * @param $oConfiguration Config The new configuration of the application
		 * @param $sPreviousVersion string PRevious version number of the module (empty string in case of first install)
		 * @param $sCurrentVersion string Current version number of the module
		 */
		public static function BeforeDatabaseCreation(Config $oConfiguration, $sPreviousVersion, $sCurrentVersion)
		{
			// If you want to migrate data from one format to another, do it here
		}

		/**
		 * Handler called after the creation/update of the database schema
		 * @param $oConfiguration Config The new configuration of the application
		 * @param $sPreviousVersion string PRevious version number of the module (empty string in case of first install)
		 * @param $sCurrentVersion string Current version number of the module
		 */
		public static function AfterDatabaseCreation(Config $oConfiguration, $sPreviousVersion, $sCurrentVersion)
		{
			if (version_compare($sPreviousVersion, $sCurrentVersion, '!=')) {
				CMDBObject::SetTrackInfo("Initialization");
				$oMyChange = CMDBObject::GetCurrentChange();

				// Load contact roles used on links between contacts and CIs (Owner, Technical contact)
				// Names are in English only, as the contact types delivered by iTop.
				// Same roles as the ones loaded by teemip-framework: they are reconciled on their name, so they are not duplicated.
				$sFileName = dirname(__FILE__).'/data/data.struct.ContactType.xml';
				SetupLog::Info("Module teemip-certificate-mgmt: loading contact roles from $sFileName");
				$oDataLoader = new XMLDataLoader();
				$oDataLoader->StartSession($oMyChange);
				$oDataLoader->LoadFile($sFileName, false, true);
				$oDataLoader->EndSession();

				// Load audit domain, category and rules related to the module
				$oDataLoader = new XMLDataLoader();

				$sLang = null;
				// Try to get app. language from configuration fil (app. upgrade)
				$sConfigFileName = APPCONF.'production/'.ITOP_CONFIG_FILE;
				if (file_exists($sConfigFileName)) {
					$oFileConfig = new Config($sConfigFileName);
					if (is_object($oFileConfig)) {
						$sLang = str_replace(' ', '_', strtolower($oFileConfig->GetDefaultLanguage()));
					}
				}

				// If still no language, get the default one
				if (null === $sLang) {
					$sLang = str_replace(' ', '_', strtolower($oConfiguration->GetDefaultLanguage()));
				}

				$sFileName = dirname(__FILE__)."/data/".$sLang.".data.teemip-certificate-mgmt.xml";
				SetupLog::Info("Searching file: $sFileName");
				if (!file_exists($sFileName)) {
					$sFileName = dirname(__FILE__)."/data/en_us.data.teemip-certificate-mgmt.xml";
				}
				SetupLog::Info("Loading file: $sFileName");
				$oDataLoader->StartSession($oMyChange);
				$oDataLoader->LoadFile($sFileName, false, true);
				$oDataLoader->EndSession();
			}
		}
	}
}
