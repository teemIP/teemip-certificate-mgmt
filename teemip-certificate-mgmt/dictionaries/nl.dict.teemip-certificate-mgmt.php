<?php
/*
 * @copyright   Copyright (C) 2010-2026 teemIP
 * @license     http://opensource.org/licenses/AGPL-3.0
 */

//////////////////////////////////////////////////////////////////////
// Classes in 'Teemip-Certificate-Mgmt Module'
//////////////////////////////////////////////////////////////////////
//

//
// Class: Certificate
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:Certificate' => 'Certificaat',
	'Class:Certificate+' => 'Digitaal certificaat (X.509)',
	'Class:Certificate:baseinfo' => 'Algemene informatie',
	'Class:Certificate:subjectinfo' => 'Onderwerp',
	'Class:Certificate:issuerinfo' => 'Uitgever',
	'Class:Certificate:keyinfo' => 'Sleutels en algoritmen',
	'Class:Certificate:dates' => 'Datums',
	'Class:Certificate/Attribute:status' => 'Status',
	'Class:Certificate/Attribute:status+' => 'Status in de levenscyclus',
	'Class:Certificate/Attribute:status/Value:implementation' => 'Implementatie',
	'Class:Certificate/Attribute:status/Value:implementation+' => '',
	'Class:Certificate/Attribute:status/Value:production' => 'Productie',
	'Class:Certificate/Attribute:status/Value:production+' => '',
	'Class:Certificate/Attribute:status/Value:decommissioning' => 'Uitfasering',
	'Class:Certificate/Attribute:status/Value:decommissioning+' => '',
	'Class:Certificate/Attribute:status/Value:obsolete' => 'Obsoleet',
	'Class:Certificate/Attribute:status/Value:obsolete+' => '',
	'Class:Certificate/Attribute:certificate_type' => 'Certificaattype',
	'Class:Certificate/Attribute:certificate_type+' => 'TLS-server, TLS-client, code signing, apparaatcertificaat, root CA, intermediate CA of overig',
	'Class:Certificate/Attribute:certificate_type/Value:tls_server' => 'TLS-server',
	'Class:Certificate/Attribute:certificate_type/Value:tls_server+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:tls_client' => 'TLS-client',
	'Class:Certificate/Attribute:certificate_type/Value:tls_client+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:code_signing' => 'Code signing',
	'Class:Certificate/Attribute:certificate_type/Value:code_signing+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:device' => 'Apparaatcertificaat',
	'Class:Certificate/Attribute:certificate_type/Value:device+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:root_ca' => 'Root CA',
	'Class:Certificate/Attribute:certificate_type/Value:root_ca+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:intermediate_ca' => 'Intermediate CA',
	'Class:Certificate/Attribute:certificate_type/Value:intermediate_ca+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:other' => 'Overig',
	'Class:Certificate/Attribute:certificate_type/Value:other+' => '',
	'Class:Certificate/Attribute:common_name' => 'Common Name (CN)',
	'Class:Certificate/Attribute:common_name+' => 'Naam van het certificaatonderwerp',
	'Class:Certificate/Attribute:subject_alt_names' => 'Subject Alternative Names (SAN)',
	'Class:Certificate/Attribute:subject_alt_names+' => 'Aanvullende DNS-namen, IP-adressen of andere identiteiten waarvoor het certificaat geldig is',
	'Class:Certificate/Attribute:issuer_id' => 'Uitgever',
	'Class:Certificate/Attribute:issuer_id+' => 'Organisatie die optreedt als uitgevende Certificate Authority (CA)',
	'Class:Certificate/Attribute:issuer_name' => 'Naam uitgever',
	'Class:Certificate/Attribute:issuer_name+' => '',
	'Class:Certificate/Attribute:serialnumber' => 'Serienummer',
	'Class:Certificate/Attribute:serialnumber+' => 'Uniek serienummer uitgegeven door de CA',
	'Class:Certificate/Attribute:fingerprint' => 'Thumbprint / Fingerprint',
	'Class:Certificate/Attribute:fingerprint+' => 'Cryptografische hash voor unieke identificatie van het certificaat, bij voorkeur SHA-256',
	'Class:Certificate/Attribute:valid_from' => 'Geldig vanaf',
	'Class:Certificate/Attribute:valid_from+' => 'Begin van de geldigheidsperiode (Not Before), in lokale tijd. Het certificaat zelf drukt deze uit in UTC.',
	'Class:Certificate/Attribute:valid_to' => 'Geldig tot',
	'Class:Certificate/Attribute:valid_to+' => 'Einde van de geldigheidsperiode (Not After), in lokale tijd. Het certificaat zelf drukt deze uit in UTC.',
	'Class:Certificate/Attribute:public_key_algorithm' => 'Public key-algoritme',
	'Class:Certificate/Attribute:public_key_algorithm+' => 'Gebruikt algoritme, bijvoorbeeld RSA of ECDSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:rsa' => 'RSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:rsa+' => '',
	'Class:Certificate/Attribute:public_key_algorithm/Value:ecdsa' => 'ECDSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:ecdsa+' => '',
	'Class:Certificate/Attribute:public_key_algorithm/Value:eddsa' => 'EdDSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:eddsa+' => 'Ed25519 of Ed448',
	'Class:Certificate/Attribute:public_key_algorithm/Value:dsa' => 'DSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:dsa+' => '',
	'Class:Certificate/Attribute:public_key_algorithm/Value:other' => 'Overig',
	'Class:Certificate/Attribute:public_key_algorithm/Value:other+' => '',
	'Class:Certificate/Attribute:key_length' => 'Sleutellengte / Curve',
	'Class:Certificate/Attribute:key_length+' => 'RSA-sleutellengte of elliptische curve',
	'Class:Certificate/Attribute:signature_algorithm' => 'Handtekeningalgoritme',
	'Class:Certificate/Attribute:signature_algorithm+' => 'Algoritme waarmee het certificaat is ondertekend',
	'Class:Certificate/Attribute:key_usage' => 'Key Usage',
	'Class:Certificate/Attribute:key_usage+' => 'Toegestane cryptografische toepassingen',
	'Class:Certificate/Attribute:key_usage/Value:digital_signature' => 'Digitale handtekening',
	'Class:Certificate/Attribute:key_usage/Value:digital_signature+' => '',
	'Class:Certificate/Attribute:key_usage/Value:non_repudiation' => 'Onweerlegbaarheid',
	'Class:Certificate/Attribute:key_usage/Value:non_repudiation+' => 'Ook bekend als content commitment',
	'Class:Certificate/Attribute:key_usage/Value:key_encipherment' => 'Sleutelversleuteling',
	'Class:Certificate/Attribute:key_usage/Value:key_encipherment+' => '',
	'Class:Certificate/Attribute:key_usage/Value:data_encipherment' => 'Gegevensversleuteling',
	'Class:Certificate/Attribute:key_usage/Value:data_encipherment+' => '',
	'Class:Certificate/Attribute:key_usage/Value:key_agreement' => 'Sleutelovereenkomst',
	'Class:Certificate/Attribute:key_usage/Value:key_agreement+' => '',
	'Class:Certificate/Attribute:key_usage/Value:key_cert_sign' => 'Ondertekening van certificaten',
	'Class:Certificate/Attribute:key_usage/Value:key_cert_sign+' => '',
	'Class:Certificate/Attribute:key_usage/Value:crl_sign' => 'Ondertekening van CRL\'s',
	'Class:Certificate/Attribute:key_usage/Value:crl_sign+' => '',
	'Class:Certificate/Attribute:key_usage/Value:encipher_only' => 'Alleen versleutelen',
	'Class:Certificate/Attribute:key_usage/Value:encipher_only+' => '',
	'Class:Certificate/Attribute:key_usage/Value:decipher_only' => 'Alleen ontsleutelen',
	'Class:Certificate/Attribute:key_usage/Value:decipher_only+' => '',
	'Class:Certificate/Attribute:extended_key_usage' => 'Extended Key Usage (EKU)',
	'Class:Certificate/Attribute:extended_key_usage+' => 'Specifieke toepassingen, bijvoorbeeld Server Authentication of Client Authentication',
	'Class:Certificate/Attribute:extended_key_usage/Value:server_auth' => 'Serverauthenticatie',
	'Class:Certificate/Attribute:extended_key_usage/Value:server_auth+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:client_auth' => 'Clientauthenticatie',
	'Class:Certificate/Attribute:extended_key_usage/Value:client_auth+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:code_signing' => 'Code signing',
	'Class:Certificate/Attribute:extended_key_usage/Value:code_signing+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:email_protection' => 'E-mailbeveiliging',
	'Class:Certificate/Attribute:extended_key_usage/Value:email_protection+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:time_stamping' => 'Tijdstempeling',
	'Class:Certificate/Attribute:extended_key_usage/Value:time_stamping+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:ocsp_signing' => 'OCSP-ondertekening',
	'Class:Certificate/Attribute:extended_key_usage/Value:ocsp_signing+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:other' => 'Overig',
	'Class:Certificate/Attribute:extended_key_usage/Value:other+' => '',
	'Class:Certificate/Attribute:policy_oid' => 'Certificate Policy OID',
	'Class:Certificate/Attribute:policy_oid+' => 'Toegepaste certificaatpolicy, indien relevant',
	'Class:Certificate/Attribute:ca_type' => 'CA-type',
	'Class:Certificate/Attribute:ca_type+' => 'Interne PKI of publieke CA',
	'Class:Certificate/Attribute:ca_type/Value:internal_pki' => 'Interne PKI',
	'Class:Certificate/Attribute:ca_type/Value:internal_pki+' => '',
	'Class:Certificate/Attribute:ca_type/Value:public_ca' => 'Publieke CA',
	'Class:Certificate/Attribute:ca_type/Value:public_ca+' => '',
	'Class:Certificate/Attribute:revocation_info' => 'Revocation-informatie',
	'Class:Certificate/Attribute:revocation_info+' => 'CRL Distribution Point en/of OCSP-responder, indien aanwezig',
	'Class:Certificate/Attribute:replacement_date' => 'Geplande vervangingsdatum',
	'Class:Certificate/Attribute:replacement_date+' => '',
	'Class:Certificate/Attribute:functionalcis_list' => 'Configuratie-items',
	'Class:Certificate/Attribute:functionalcis_list+' => 'Alle configuratie-items die dit certificaat gebruiken',
));

//
// Class: lnkCertificateToFunctionalCI
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:lnkCertificateToFunctionalCI' => 'Link Certificaat / Functioneel CI',
	'Class:lnkCertificateToFunctionalCI+' => '',
	'Class:lnkCertificateToFunctionalCI/Name' => '%1$s / %2$s',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_id' => 'Certificaat',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_id+' => '',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_name' => 'Naam certificaat',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_name+' => '',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_id' => 'Functioneel CI',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_id+' => '',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_name' => 'Naam functioneel CI',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_name+' => '',
));

//
// Class: FunctionalCI
//

Dict::Add('NL NL', 'Dutch', 'Nederlands', array(
	'Class:FunctionalCI/Attribute:certificates_list' => 'Certificaten',
	'Class:FunctionalCI/Attribute:certificates_list+' => 'Alle certificaten die door dit configuratie-item worden gebruikt',
));
