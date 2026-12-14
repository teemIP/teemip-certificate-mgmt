<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

SetupWebPage::AddModule(
	__FILE__, // Path to the current file, all other file names are relative to the directory containing this file
	'teemip-certificate-mgmt/1.0.0',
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
		'installer' => '',

		// Components
		//
		'datamodel' => array(
			'vendor/autoload.php',
			'src/Hook/UpdateCertificatesValidity.php',
			'model.teemip-certificate-mgmt.php',
		),
		'webservice' => array(),
		'data.struct' => array(
			// Audit domain, categories and rules. Loaded at first install, localized by iTop from the default language (.fr_fr.xml, ...)
			'data/data.teemip-certificate-mgmt.en_us.xml',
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
