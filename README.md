# ![](https://wiki.teemip.com/lib/exe/fetch.php?media=extensions:picto_certificatemanagement.png "") teemIP Certificate Management

teemIP extension that documents digital certificates and the configuration items using them.

## Description

The teemIP Certificate Management extension brings a Certificate class to the CMDB. It documents X.509 certificates (TLS server and client
certificates, code signing certificates, device certificates, root and intermediate CAs): subject and alternative names, issuer, serial
number, fingerprint, validity period, key and signature algorithms, key usages. Certificates are linked to the configuration items that
use them, so that the impact of an expiring certificate can be assessed. An audit rule flags certificates in production that are about
to expire.

## Documentation

Comprehensive documentation can be found on teemIP’s [wiki][1], namely in the chapter dedicated to the extension:

[Certificate Management][2]

[1]: https://wiki.teemip.com
[2]: https://wiki.teemip.com/doku.php?id=extensions:teemip-certificate-mgmt
