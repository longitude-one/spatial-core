# Quality tools

This directory contains quality tool configurations and the coverage checker.
Run all commands from the repository root.

## Setup

Use a maintained PHP 8.4 or PHP 8.5 release for the complete quality suite and Node.js 22 or later for Markdown linting.

```bash
composer install
composer update-tools
npm install --ignore-scripts
```

## Daily use

```bash
composer quality
```

Checks coding style, static analysis, code quality, and Markdown formatting.

To automatically fix PHP coding style:

```bash
composer cs-fix
```

Review the changes and rerun the checks.

## Before contributing

Before each commit, run:

```bash
composer test
composer quality
```

Before opening or updating a merge request, run:

```bash
composer check
```

This validates Composer configuration, audits dependencies, runs tests with
coverage, checks the coverage threshold, and runs all quality checks.
Coverage requires PCOV.

Resolve all failures before submitting your changes.

The [PHP 8.4 migration audit](php-84-migration.md) records dependency versions,
enum decisions and the checks assigned to each PHP version in CI.
