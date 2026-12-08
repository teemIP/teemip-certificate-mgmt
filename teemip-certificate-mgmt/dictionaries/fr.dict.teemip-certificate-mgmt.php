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

Dict::Add('FR FR', 'French', 'Français', array(
	'Class:Certificate' => 'Certificat',
	'Class:Certificate+' => 'Certificat numérique (X.509)',
	'Class:Certificate:baseinfo' => 'Information Générale',
	'Class:Certificate:subjectinfo' => 'Sujet',
	'Class:Certificate:issuerinfo' => 'Émetteur',
	'Class:Certificate:keyinfo' => 'Clés et Algorithmes',
	'Class:Certificate:dates' => 'Dates',
	'Class:Certificate/Attribute:status' => 'Statut',
	'Class:Certificate/Attribute:status+' => 'Statut du cycle de vie',
	'Class:Certificate/Attribute:status/Value:implementation' => 'Implémentation',
	'Class:Certificate/Attribute:status/Value:implementation+' => '',
	'Class:Certificate/Attribute:status/Value:production' => 'Production',
	'Class:Certificate/Attribute:status/Value:production+' => '',
	'Class:Certificate/Attribute:status/Value:decommissioning' => 'En cours de retrait',
	'Class:Certificate/Attribute:status/Value:decommissioning+' => '',
	'Class:Certificate/Attribute:status/Value:obsolete' => 'Obsolète',
	'Class:Certificate/Attribute:status/Value:obsolete+' => '',
	'Class:Certificate/Attribute:certificate_type' => 'Type de certificat',
	'Class:Certificate/Attribute:certificate_type+' => 'Serveur TLS, client TLS, signature de code, certificat d\'équipement, CA racine, CA intermédiaire ou autre',
	'Class:Certificate/Attribute:certificate_type/Value:tls_server' => 'Serveur TLS',
	'Class:Certificate/Attribute:certificate_type/Value:tls_server+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:tls_client' => 'Client TLS',
	'Class:Certificate/Attribute:certificate_type/Value:tls_client+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:code_signing' => 'Signature de code',
	'Class:Certificate/Attribute:certificate_type/Value:code_signing+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:device' => 'Certificat d\'équipement',
	'Class:Certificate/Attribute:certificate_type/Value:device+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:root_ca' => 'CA racine',
	'Class:Certificate/Attribute:certificate_type/Value:root_ca+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:intermediate_ca' => 'CA intermédiaire',
	'Class:Certificate/Attribute:certificate_type/Value:intermediate_ca+' => '',
	'Class:Certificate/Attribute:certificate_type/Value:other' => 'Autre',
	'Class:Certificate/Attribute:certificate_type/Value:other+' => '',
	'Class:Certificate/Attribute:common_name' => 'Nom commun (CN)',
	'Class:Certificate/Attribute:common_name+' => 'Nom du sujet du certificat',
	'Class:Certificate/Attribute:subject_alt_names' => 'Noms alternatifs du sujet (SAN)',
	'Class:Certificate/Attribute:subject_alt_names+' => 'Noms DNS, adresses IP ou autres identités supplémentaires pour lesquels le certificat est valide',
	'Class:Certificate/Attribute:issuer_id' => 'Émetteur',
	'Class:Certificate/Attribute:issuer_id+' => 'Organisation agissant comme autorité de certification (CA) émettrice',
	'Class:Certificate/Attribute:issuer_name' => 'Nom de l\'émetteur',
	'Class:Certificate/Attribute:issuer_name+' => '',
	'Class:Certificate/Attribute:serialnumber' => 'Numéro de série',
	'Class:Certificate/Attribute:serialnumber+' => 'Numéro de série unique attribué par la CA',
	'Class:Certificate/Attribute:fingerprint' => 'Empreinte',
	'Class:Certificate/Attribute:fingerprint+' => 'Empreinte cryptographique identifiant le certificat de manière unique, de préférence SHA-256',
	'Class:Certificate/Attribute:valid_from' => 'Valide à partir du',
	'Class:Certificate/Attribute:valid_from+' => 'Début de la période de validité (Not Before), en heure locale. Le certificat lui-même l\'exprime en UTC.',
	'Class:Certificate/Attribute:valid_to' => 'Valide jusqu\'au',
	'Class:Certificate/Attribute:valid_to+' => 'Fin de la période de validité (Not After), en heure locale. Le certificat lui-même l\'exprime en UTC.',
	'Class:Certificate/Attribute:public_key_algorithm' => 'Algorithme de clé publique',
	'Class:Certificate/Attribute:public_key_algorithm+' => 'Algorithme utilisé, par exemple RSA ou ECDSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:rsa' => 'RSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:rsa+' => '',
	'Class:Certificate/Attribute:public_key_algorithm/Value:ecdsa' => 'ECDSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:ecdsa+' => '',
	'Class:Certificate/Attribute:public_key_algorithm/Value:eddsa' => 'EdDSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:eddsa+' => 'Ed25519 ou Ed448',
	'Class:Certificate/Attribute:public_key_algorithm/Value:dsa' => 'DSA',
	'Class:Certificate/Attribute:public_key_algorithm/Value:dsa+' => '',
	'Class:Certificate/Attribute:public_key_algorithm/Value:other' => 'Autre',
	'Class:Certificate/Attribute:public_key_algorithm/Value:other+' => '',
	'Class:Certificate/Attribute:key_length' => 'Longueur de clé / Courbe',
	'Class:Certificate/Attribute:key_length+' => 'Longueur de clé RSA ou courbe elliptique',
	'Class:Certificate/Attribute:signature_algorithm' => 'Algorithme de signature',
	'Class:Certificate/Attribute:signature_algorithm+' => 'Algorithme utilisé pour signer le certificat',
	'Class:Certificate/Attribute:key_usage' => 'Usage de la clé',
	'Class:Certificate/Attribute:key_usage+' => 'Usages cryptographiques autorisés',
	'Class:Certificate/Attribute:key_usage/Value:digital_signature' => 'Signature numérique',
	'Class:Certificate/Attribute:key_usage/Value:digital_signature+' => '',
	'Class:Certificate/Attribute:key_usage/Value:non_repudiation' => 'Non-répudiation',
	'Class:Certificate/Attribute:key_usage/Value:non_repudiation+' => 'Également appelé content commitment',
	'Class:Certificate/Attribute:key_usage/Value:key_encipherment' => 'Chiffrement de clé',
	'Class:Certificate/Attribute:key_usage/Value:key_encipherment+' => '',
	'Class:Certificate/Attribute:key_usage/Value:data_encipherment' => 'Chiffrement de données',
	'Class:Certificate/Attribute:key_usage/Value:data_encipherment+' => '',
	'Class:Certificate/Attribute:key_usage/Value:key_agreement' => 'Accord de clé',
	'Class:Certificate/Attribute:key_usage/Value:key_agreement+' => '',
	'Class:Certificate/Attribute:key_usage/Value:key_cert_sign' => 'Signature de certificats',
	'Class:Certificate/Attribute:key_usage/Value:key_cert_sign+' => '',
	'Class:Certificate/Attribute:key_usage/Value:crl_sign' => 'Signature de CRL',
	'Class:Certificate/Attribute:key_usage/Value:crl_sign+' => '',
	'Class:Certificate/Attribute:key_usage/Value:encipher_only' => 'Chiffrement seul',
	'Class:Certificate/Attribute:key_usage/Value:encipher_only+' => '',
	'Class:Certificate/Attribute:key_usage/Value:decipher_only' => 'Déchiffrement seul',
	'Class:Certificate/Attribute:key_usage/Value:decipher_only+' => '',
	'Class:Certificate/Attribute:extended_key_usage' => 'Usage étendu de la clé (EKU)',
	'Class:Certificate/Attribute:extended_key_usage+' => 'Usages spécifiques, par exemple Authentification serveur ou Authentification client',
	'Class:Certificate/Attribute:extended_key_usage/Value:server_auth' => 'Authentification serveur',
	'Class:Certificate/Attribute:extended_key_usage/Value:server_auth+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:client_auth' => 'Authentification client',
	'Class:Certificate/Attribute:extended_key_usage/Value:client_auth+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:code_signing' => 'Signature de code',
	'Class:Certificate/Attribute:extended_key_usage/Value:code_signing+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:email_protection' => 'Protection des e-mails',
	'Class:Certificate/Attribute:extended_key_usage/Value:email_protection+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:time_stamping' => 'Horodatage',
	'Class:Certificate/Attribute:extended_key_usage/Value:time_stamping+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:ocsp_signing' => 'Signature OCSP',
	'Class:Certificate/Attribute:extended_key_usage/Value:ocsp_signing+' => '',
	'Class:Certificate/Attribute:extended_key_usage/Value:other' => 'Autre',
	'Class:Certificate/Attribute:extended_key_usage/Value:other+' => '',
	'Class:Certificate/Attribute:policy_oid' => 'OID de la politique de certification',
	'Class:Certificate/Attribute:policy_oid+' => 'Politique de certification appliquée, le cas échéant',
	'Class:Certificate/Attribute:ca_type' => 'Type de CA',
	'Class:Certificate/Attribute:ca_type+' => 'PKI interne ou CA publique',
	'Class:Certificate/Attribute:ca_type/Value:internal_pki' => 'PKI interne',
	'Class:Certificate/Attribute:ca_type/Value:internal_pki+' => '',
	'Class:Certificate/Attribute:ca_type/Value:public_ca' => 'CA publique',
	'Class:Certificate/Attribute:ca_type/Value:public_ca+' => '',
	'Class:Certificate/Attribute:revocation_info' => 'Informations de révocation',
	'Class:Certificate/Attribute:revocation_info+' => 'Point de distribution de la CRL et/ou répondeur OCSP, le cas échéant',
	'Class:Certificate/Attribute:replacement_date' => 'Date de remplacement prévue',
	'Class:Certificate/Attribute:replacement_date+' => '',
	'Class:Certificate/Attribute:functionalcis_list' => 'Éléments de configuration',
	'Class:Certificate/Attribute:functionalcis_list+' => 'Tous les éléments de configuration utilisant ce certificat',
));

//
// Class: lnkCertificateToFunctionalCI
//

Dict::Add('FR FR', 'French', 'Français', array(
	'Class:lnkCertificateToFunctionalCI' => 'Lien Certificat / CI fonctionnel',
	'Class:lnkCertificateToFunctionalCI+' => '',
	'Class:lnkCertificateToFunctionalCI/Name' => '%1$s / %2$s',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_id' => 'Certificat',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_id+' => '',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_name' => 'Nom du certificat',
	'Class:lnkCertificateToFunctionalCI/Attribute:certificate_name+' => '',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_id' => 'CI fonctionnel',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_id+' => '',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_name' => 'Nom du CI fonctionnel',
	'Class:lnkCertificateToFunctionalCI/Attribute:functionalci_name+' => '',
));

//
// Class: FunctionalCI
//

Dict::Add('FR FR', 'French', 'Français', array(
	'Class:FunctionalCI/Attribute:certificates_list' => 'Certificats',
	'Class:FunctionalCI/Attribute:certificates_list+' => 'Tous les certificats utilisés par cet élément de configuration',
));
