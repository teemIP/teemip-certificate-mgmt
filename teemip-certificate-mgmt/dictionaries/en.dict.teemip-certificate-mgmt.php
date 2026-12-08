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

Dict::Add('EN US', 'English', 'English', array(
	'Class:Certificate' => 'Certificate',
	'Class:Certificate+' => 'Digital certificate (X.509)',
	'Class:Certificate:baseinfo' => 'General Information',
	'Class:Certificate:subjectinfo' => 'Subject',
	'Class:Certificate:issuerinfo' => 'Issuer',
	'Class:Certificate:keyinfo' => 'Keys and Algorithms',
	'Class:Certificate:dates' => 'Dates',
	'Class:Certificate/Attribute:status' => 'Status',
	'Class:Certificate/Attribute:status+' => 'Asset lifecycle status',
	'Class:Certificate/Attribute:status/Value:implementation' => 'Implementation',
	'Class:Certificate/Attribute:status/Value:implementation+' => '',
	'Class:Certificate/Attribute:status/Value:production' => 'Production',
	'Class:Certificate/Attribute:status/Value:production+' => '',
	'Class:Certificate/Attribute:status/Value:decommissioning' => 'Decommissioning',
	'Class:Certificate/Attribute:status/Value:decommissioning+' => '',
	'Class:Certificate/Attribute:status/Value:obsolete' => 'Obsolete',
	'Class:Certificate/Attribute:status/Value:obsolete+' => '',
	'Class:Certificate/Attribute:certificate_type' => 'Certificate type',
	'Class:Certificate/Attribute:certificate_type+' => 'TLS server, TLS client, code signing, device certificate, root CA, intermediate CA or other',
	'Class:Certificate/Attribute:certificate_type/Value:tls_server' => 'TLS server',
	'Class:Certificate/Attribute:certificate_type/Value:tls_server+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:tls_client' => 'TLS client',
	'Class:Certificate/Attribute:certificate_type/Value:tls_client+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:code_signing' => 'Code signing',
	'Class:Certificate/Attribute:certificate_type/Value:code_signing+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:device' => 'Device certificate',
	'Class:Certificate/Attribute:certificate_type/Value:device+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:root_ca' => 'Root CA',
	'Class:Certificate/Attribute:certificate_type/Value:root_ca+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:intermediate_ca' => 'Intermediate CA',
	'Class:Certificate/Attribute:certificate_type/Value:intermediate_ca+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:other' => 'Other',
	'Class:Certificate/Attribute:certificate_type/Value:other+' => '',
	'Class:Certificate/Attribute:common_name' => 'Common Name (CN)',
	'Class:Certificate/Attribute:common_name+' => 'Name of the certificate subject',
	'Class:Certificate/Attribute:subject_alt_names' => 'Subject Alternative Names (SAN)',
	'Class:Certificate/Attribute:subject_alt_names+' => 'Additional DNS names, IP addresses or other identities for which the certificate is valid',
	'Class:Certificate/Attribute:issuer_id' => 'Issuer',
	'Class:Certificate/Attribute:issuer_id+' => 'Organization acting as issuing Certificate Authority (CA)',
	'Class:Certificate/Attribute:issuer_name' => 'Issuer name',
	'Class:Certificate/Attribute:issuer_name+' => '',
	'Class:Certificate/Attribute:serialnumber' => 'Serial number',
	'Class:Certificate/Attribute:serialnumber+' => 'Unique serial number issued by the CA',
	'Class:Certificate/Attribute:fingerprint' => 'Thumbprint / Fingerprint',
	'Class:Certificate/Attribute:fingerprint+' => 'Cryptographic hash for unique identification of the certificate, preferably SHA-256',
	'Class:Certificate/Attribute:valid_from' => 'Valid from',
	'Class:Certificate/Attribute:valid_from+' => 'Start of the validity period (Not Before), in local time. The certificate itself expresses it in UTC.',
	'Class:Certificate/Attribute:valid_to' => 'Valid to',
	'Class:Certificate/Attribute:valid_to+' => 'End of the validity period (Not After), in local time. The certificate itself expresses it in UTC.',
	'Class:Certificate/Attribute:public_key_algorithm' => 'Public key algorithm',
	'Class:Certificate/Attribute:public_key_algorithm+' => 'Algorithm used, for example RSA or ECDSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:rsa' => 'RSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:rsa+' => '',
	'Class:Certificate/Attribute:public_key_algorithm/Value:ecdsa' => 'ECDSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:ecdsa+' => '',
	'Class:Certificate/Attribute:public_key_algorithm/Value:eddsa' => 'EdDSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:eddsa+' => 'Ed25519 or Ed448',
	'Class:Certificate/Attribute:public_key_algorithm/Value:dsa' => 'DSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:dsa+' => '',
	'Class:Certificate/Attribute:public_key_algorithm/Value:other' => 'Other',
	'Class:Certificate/Attribute:public_key_algorithm/Value:other+' => '',
	'Class:Certificate/Attribute:key_length' => 'Key length / Curve',
	'Class:Certificate/Attribute:key_length+' => 'RSA key length or elliptic curve',
	'Class:Certificate/Attribute:signature_algorithm' => 'Signature algorithm',
	'Class:Certificate/Attribute:signature_algorithm+' => 'Algorithm used to sign the certificate',
	'Class:Certificate/Attribute:key_usage' => 'Key usage',
	'Class:Certificate/Attribute:key_usage+' => 'Permitted cryptographic uses',
	'Class:Certificate/Attribute:key_usage/Value:digital_signature' => 'Digital signature',
	'Class:Certificate/Attribute:key_usage/Value:digital_signature+' => '',
	'Class:Certificate/Attribute:key_usage/Value:non_repudiation' => 'Non repudiation',
	'Class:Certificate/Attribute:key_usage/Value:non_repudiation+' => 'Also known as content commitment',
	'Class:Certificate/Attribute:key_usage/Value:key_encipherment' => 'Key encipherment',
	'Class:Certificate/Attribute:key_usage/Value:key_encipherment+' => '',
	'Class:Certificate/Attribute:key_usage/Value:data_encipherment' => 'Data encipherment',
	'Class:Certificate/Attribute:key_usage/Value:data_encipherment+' => '',
	'Class:Certificate/Attribute:key_usage/Value:key_agreement' => 'Key agreement',
	'Class:Certificate/Attribute:key_usage/Value:key_agreement+' => '',
	'Class:Certificate/Attribute:key_usage/Value:key_cert_sign' => 'Certificate signing',
	'Class:Certificate/Attribute:key_usage/Value:key_cert_sign+' => '',
	'Class:Certificate/Attribute:key_usage/Value:crl_sign' => 'CRL signing',
	'Class:Certificate/Attribute:key_usage/Value:crl_sign+' => '',
	'Class:Certificate/Attribute:key_usage/Value:encipher_only' => 'Encipher only',
	'Class:Certificate/Attribute:key_usage/Value:encipher_only+' => '',
	'Class:Certificate/Attribute:key_usage/Value:decipher_only' => 'Decipher only',
	'Class:Certificate/Attribute:key_usage/Value:decipher_only+' => '',
	'Class:Certificate/Attribute:extended_key_usage' => 'Extended Key Usage (EKU)',
	'Class:Certificate/Attribute:extended_key_usage+' => 'Specific purposes, for example Server Authentication or Client Authentication',
	'Class:Certificate/Attribute:extended_key_usage/Value:server_auth' => 'Server authentication',
	'Class:Certificate/Attribute:extended_key_usage/Value:server_auth+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:client_auth' => 'Client authentication',
	'Class:Certificate/Attribute:extended_key_usage/Value:client_auth+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:code_signing' => 'Code signing',
	'Class:Certificate/Attribute:extended_key_usage/Value:code_signing+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:email_protection' => 'Email protection',
	'Class:Certificate/Attribute:extended_key_usage/Value:email_protection+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:time_stamping' => 'Time stamping',
	'Class:Certificate/Attribute:extended_key_usage/Value:time_stamping+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:ocsp_signing' => 'OCSP signing',
	'Class:Certificate/Attribute:extended_key_usage/Value:ocsp_signing+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:other' => 'Other',
	'Class:Certificate/Attribute:extended_key_usage/Value:other+' => '',
	'Class:Certificate/Attribute:policy_oid' => 'Certificate Policy OID',
	'Class:Certificate/Attribute:policy_oid+' => 'Applied certificate policy, if relevant',
	'Class:Certificate/Attribute:ca_type' => 'CA type',
	'Class:Certificate/Attribute:ca_type+' => 'Internal PKI or public CA',
	'Class:Certificate/Attribute:ca_type/Value:internal_pki' => 'Internal PKI',
	'Class:Certificate/Attribute:ca_type/Value:internal_pki+' => '',
	'Class:Certificate/Attribute:ca_type/Value:public_ca' => 'Public CA',
	'Class:Certificate/Attribute:ca_type/Value:public_ca+' => '',
	'Class:Certificate/Attribute:revocation_info' => 'Revocation information',
	'Class:Certificate/Attribute:revocation_info+' => 'CRL Distribution Point and/or OCSP responder, if present',
	'Class:Certificate/Attribute:replacement_date' => 'Planned replacement date',
	'Class:Certificate/Attribute:replacement_date+' => '',
	'Class:Certificate/Attribute:functionalcis_list' => 'Configuration items',
	'Class:Certificate/Attribute:functionalcis_list+' => 'All configuration items using this certificate',
));

//
// Class: lnkCertificateToFunctionalCI
//

Dict::Add('EN US', 'English', 'English', array(
	'Class:lnkCertificateToFunctionalCI' => 'Link Certificate / Functional CI',
	'Class:lnkCertificateToFunctionalCI+' => '',
	'Class:lnkCertificateToFunctionalCI/Name' => '%1$s / %2$s',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_id' => 'Certificate',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_id+' => '',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_name' => 'Certificate name',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_name+' => '',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_id' => 'Functional CI',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_id+' => '',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_name' => 'Functional CI name',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_name+' => '',
));

//
// Class: FunctionalCI
//

Dict::Add('EN US', 'English', 'English', array(
	'Class:FunctionalCI/Attribute:certificates_list' => 'Certificates',
	'Class:FunctionalCI/Attribute:certificates_list+' => 'All the certificates used by this configuration item',
));
