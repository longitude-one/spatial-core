# Tests

This directory contains the automated PHPUnit tests.
Run all commands from the repository root.

## Setup

Use PHP 8.4.1 or later with Composer. PHPUnit 13.5 sets the patch-level minimum for the test suite.

```bash
composer install
```

## Run tests

Run the complete suite without coverage:

```bash
composer test
```

Run a specific test class or method, replacing `ExampleTest` with its name:

```bash
composer test -- --filter ExampleTest
```

## Coverage

With PCOV installed, generate coverage reports and check the configured threshold:

```bash
composer coverage
composer coverage-check
```

Reports are available in `build/coverage/`, including HTML in
`build/coverage/html/index.html`.

The CI matrix runs the complete test suite on PHP 8.4, 8.5 and 8.6.
PHP 8.4 generates and checks Clover coverage with PCOV. PHP 8.5 and 8.6 run PHPUnit without coverage.

## Contributing

Cover behavior changes and add a regression test for each bug fix.
Run the complete suite before each commit.

See [Quality tools](../quality/README.md) for checks required before submitting
a merge request.
