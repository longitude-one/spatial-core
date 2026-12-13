# Quality tools

## Getting started

Install project and quality dependencies, then the Markdown linter:

```bash
composer install
composer update-tools
npm install --prefix quality --ignore-scripts
```

Run all quality tools:

```bash
composer quality
```

Run the test suite:

```bash
composer test
```

Run the full validation, including coverage and dependency audits:

```bash
composer check
```

Coverage requires PCOV. Fix PHP coding style with `composer cs-fix`.
