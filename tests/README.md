# CMB Test Suite [![Tests](https://github.com/CMB2/CMB2/workflows/PHPUnit%20Tests/badge.svg)](https://github.com/CMB2/CMB2/actions)

Running this fork's tests
-------------------------

This fork runs the suite with `lipemat/wp-unit`, as multisite. From the repository root:

```bash
phpunit -c dev/wp-unit/phpunit.xml.dist                              # full test suite
phpunit -c dev/wp-unit/phpunit.xml.dist tests/Test_CMB2_Types.php    # single test file
WP_TESTS_SINGLE_SITE=1 phpunit -c dev/wp-unit/phpunit.xml.dist       # single site
```

* `dev/wp-unit/default-local-config.php` supplies the framework path and database. To use other values, create `dev/wp-unit/local-config.php`, which replaces it.
* Name each test file after its class, such as `Test_CMB2_Types.php`. PHPUnit 11 rejects upstream's `test-cmb-*.php` names, so rename any new ones when merging upstream.
* Data providers and groups need both the annotation (PHPUnit 9) and the attribute (PHPUnit 11).

The upstream instructions below use the WordPress core test library, which this fork's tests no longer support.

Upstream instructions
---------------------

The CMB Test Suite uses PHPUnit to help us maintain the best possible code quality.

GitHub Actions Automated Testing
---------------------------------

The master branch of CMB is automatically tested using GitHub Actions. The badge above will show you the latest test's output. GitHub Actions will also automatically test all new Pull Requests to make sure they will not break our build.

Quick Start (For Manual Runs)
-----------------------------

### 1. Clone this repository
```bash
git clone git@github.com:CMB2/CMB2.git ./
```

### 2. Install Dependencies
Use Composer to install PHPUnit and other dependencies:
```bash
composer install
```

This installs PHPUnit 9.6+ and the required polyfills for compatibility.

### 3. Initialize local testing environment
If you haven't already installed the WordPress testing library, we have a helpful script to do so for you.

Note: you'll need to already have `svn`, `wget`, and `mysql` available.

Change to the CMB directory:
```bash
cd CMB2
```

```bash
# Standard MySQL setup
bash tests/bin/install-wp-tests.sh wordpress_test root '' localhost latest

# For Local by Flywheel (adjust path to your site's MySQL socket)
bash tests/bin/install-wp-tests.sh wordpress_test root root "/Users/USERNAME/Library/Application Support/Local/run/SITE_ID/mysql/mysqld.sock" latest
```

Parameters:
* `wordpress_test` is the name of the test database (**all data will be deleted!**)
* `root` is the MySQL user name
* `''` or `root` is the MySQL user password
* `localhost` or socket path is the MySQL server host
* `latest` is the WordPress version; could also be `6.4`, `6.3` etc.

### 4. Run the tests manually
Note: MySQL must be running in order for tests to run.
```bash
composer test
# or directly
vendor/bin/phpunit
```

### 5. Bonus Round: Run tests automatically before each commit
You can set up a git pre-commit hook to run PHPUnit before each commit:

```bash
echo '#!/bin/sh
vendor/bin/phpunit' > .git/hooks/pre-commit
chmod +x .git/hooks/pre-commit
```

If a test fails, the commit will be rejected, giving you the opportunity to fix the problem first.
