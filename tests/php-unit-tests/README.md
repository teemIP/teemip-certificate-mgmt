# PHPUnit tests of teemip-certificate-mgmt

Same organisation as the tests of Combodo extensions: tests extend the iTop test framework
(`Combodo\iTop\Test\UnitTest\ItopDataTestCase`) and run against an **installed iTop / teemIP instance** where the
extension is installed. They live at the root of the repository, outside the modules: the setup never copies them
into an instance.

| Directory | Content |
|---|---|
| `unitary-tests/` | Logic of the module: normalization of identifiers, name, validity status, read-only computed attributes, scheduling of the daily update. Certificates are created in memory only, nothing is written in the database |
| `integration-tests/` | Behaviour on write: values computed by event listeners, format checks, uniqueness rules, daily update of the validity of certificates stored in the database. Objects are written through `DBInsert()` / `DBUpdate()` in a transaction rolled back at the end of each test |

`ItopDataTestCase` starts the compiled data model of the instance (the code tested is the one **installed** in
`env-production`: rerun the setup after changing `src/` or the XML data model) and runs each test in a transaction
rolled back at the end (`USE_TRANSACTION`).

Integration tests leave no data in the instance, but MySQL / MariaDB do not roll back `AUTO_INCREMENT` counters:
identifiers used by the tests are skipped by the next objects created. Use a test instance, not a production one.
The daily update also goes through the certificates already present in the instance (rolled back as well): tests
only make assertions on the certificates they create.

## Prerequisites

- A **test instance** with `teemip-certificate-mgmt` installed.
- Test dependencies of iTop, once per instance:
  ```bash
  cd <itop>/tests/php-unit-tests
  composer install
  ```
- The user running the tests must read `<itop>/conf/production/config-itop.php` and write in `<itop>/log/`
  (e.g. member of the `www-data` group).
- `ITOP_ROOT` = root directory of the instance. `bootstrap.php` loads `<ITOP_ROOT>/tests/php-unit-tests/unittestautoload.php`
  and says what is missing otherwise. Give it in one of these ways:
  - environment variable: `export ITOP_ROOT=/path/to/itop`;
  - local configuration: copy `phpunit.xml.dist` to `phpunit.xml` (ignored by git) and set
    `<env name="ITOP_ROOT" value="/path/to/itop"/>`.

## Running the tests

### Command line

From this directory:
```bash
ITOP_ROOT=/path/to/itop php /path/to/itop/tests/php-unit-tests/vendor/bin/phpunit -c phpunit.xml.dist
```
One class or one case of a data provider:
```bash
... -c phpunit.xml.dist --testsuite Unitary        # or Integration
... -c phpunit.xml.dist --filter TipCertificateValidityTest
... -c phpunit.xml.dist --filter 'testComputeValidity@root CA at 90 days is expiring'
```

### PhpStorm

1. **Settings › PHP › Test Frameworks › + › PHPUnit Local**: *Use Composer autoloader*, path
   `<itop>/tests/php-unit-tests/vendor/autoload.php` (refresh: PHPUnit 9.x is detected).
2. Same page, *Test Runner*: *Default configuration file* = this `phpunit.xml.dist` (or your local `phpunit.xml`).
3. If `ITOP_ROOT` is not in a local `phpunit.xml`: **Run › Edit Configurations › Edit configuration templates ›
   PHPUnit**, *Environment variables* `ITOP_ROOT=/path/to/itop`.
4. Run a class or a test with the green arrow in the gutter, or *Run 'unitary-tests'* on the directory.

## Writing tests

- Files named `<Class>Test.php`, methods `test<Method>...`, data providers returning arrays keyed by a readable
  label (shown when a case fails).
- Namespace `TeemIp\TeemIp\Extension\CertificateManagement\Test\UnitTest\Unitary` (or `...\Integration`).
- Integration tests create objects with `createObject()` (goes through `DBInsert()`, so event listeners and checks
  run) and an organization with `CREATE_TEST_ORG = true`. To simulate data written by a former version, update the
  table directly (`CMDBSource::Query`), using the SQL column of the attribute (`fingerprint_sha256` is stored in
  `fingerprint`).
- Do not depend on the date of the run: pass the reference time to the computation (`ComputeValidity($iNow, ...)`).
- Module settings changed by a test (`MetaModel::GetConfig()->SetModuleSetting(...)`) are restored in `tearDown()`.
