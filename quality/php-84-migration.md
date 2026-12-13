# PHP 8.4 migration audit

This audit records the runtime, dependency and enum decisions for [Story #25](https://github.com/longitude-one/spatial-core/issues/25).
Spatial Core 2.0 requires PHP `^8.4` with `ext-mbstring`. PHP 8.4.0 resolves as a Composer consumer.
PHPUnit 13.5.2 requires PHP 8.4.1 or later for development.

## Dependencies

The inventory uses the baseline installed version where recorded and the previous manifest constraint otherwise.
The resolved column is the local migration snapshot. Composer and npm resolve dependencies afresh in CI.

| Dependency | Baseline version or constraint | Resolved |
| --- | --- | --- |
| PHP runtime constraint | `^8.3` | `^8.4` |
| PHP extensions | `ext-mbstring`, `ext-dom` for development | `ext-mbstring`, `ext-dom` for development |
| PHPUnit | 12.5.48 | 13.5.2 |
| PHPCOV | 11.0.4 | 13.3.1 |
| PHP-CS-Fixer | 3.95.33 | 3.95.33 |
| PHPStan | 2.4.0 | 2.4.0 |
| PHPStan Extension Installer | 1.4.4 | 1.4.4 |
| PHPStan Deprecation Rules | `^2.0` | 2.0.7 |
| PHPStan PHPUnit | 2.1.11 | 2.1.11 |
| PHPStan Symfony | 2.1.3 | 2.1.3 |
| PHPMD | 3.0.0 | 3.0.0 |
| PHP_CodeSniffer | 4.0.4 | 4.0.4 |
| Markdownlint CLI | `^0.50.0` | 0.50.1 |

Tools with the same baseline and resolved version were already on their latest stable releases at the time of resolution.
The compatible transitive graph includes PHP Code Coverage 14.6.1, PDepend 3.1.0, Symfony Console 8.2.1 and minimatch 11.0.13.
The PHPUnit upgrade removed `theseer/tokenizer` and added `sebastian/file-filter`, `sebastian/git-state` and `sebastian/version-requirement`.
Markdownlint CLI 0.50.1 widened the eligible minimatch releases, so the 11.0.8 override was removed.
Validation and security audits passed for the five Composer projects. The npm audit also reported zero advisories.

Both PHPUnit configurations use the 13.5 schema and keep test dependency resolution and defect ordering.
PHPStan analyzes against PHP 8.4 so a newer interpreter cannot hide calls to APIs unavailable at the runtime floor.

## CI tools

| Action | Before | After |
| --- | --- | --- |
| GitHub Script | `v8` | `v9` |
| Checkout | `v7` | `v7` |
| Cache | `v6` | `v6` |
| Setup Node | `v7` | `v7` |
| Setup PHP | `v2` | `v2` |
| Codecov | `v7.1.1` | `v7.1.1` |

The GitHub Script step uses the client provided by the action. [Setup PHP provides PHP 8.6 stable builds](https://github.com/shivammathur/setup-php/issues/1161).
PHP 8.4, 8.5 and 8.6 run the full PHPUnit suite.
CI runs PCOV coverage and reporting, Composer validation and audits, PHP-CS-Fixer, PHPStan, PHPMD and PHP_CodeSniffer on PHP 8.4.
PHP 8.5 and 8.6 install the test dependencies and run PHPUnit without coverage. Running the extra checks once reduces runner time.

The migration identified these tool limitations on PHP 8.6.

- PCOV 1.0.12 needs a patch. An Xdebug release with PHP 8.6 support was available as a pre-release during the migration.
  [PCOV packaging notes](https://dfsg-new-queue.debian.org/reviews/php-pcov) · [Xdebug downloads](https://xdebug.org/download).
- PHP-CS-Fixer 3.95.33 supports up to PHP 8.5. [PHP-CS-Fixer requirements](https://github.com/PHP-CS-Fixer/PHP-CS-Fixer#supported-php-versions).
- PDepend emits the `spl_object_hash()` deprecation, which disrupts parallel PHPMD analysis.
  [PHP 8.6 deprecations](https://www.php.net/manual/en/migration86.deprecated.php).

## Enum audit

| Enum | Decision |
| --- | --- |
| `AxisEnum` | Keep its unit cases, typed public constants, and explicit latitude and longitude matches. |
| `ByteOrderEnum` | Keep its two integer-backed WKB markers. |
| `CoordinateDimensionEnum` | Keep explicit ordinate order, WKT modifiers, and SQL/MM WKB offsets. Coordinate dimension and Z presence remain distinct. |
| `CoordinateReferenceSystemKindEnum` | Keep its string-backed CRS labels. |
| `GeometryTypeEnum` | Keep the shared WKB table and strict `array_search()`. `array_find_key()` would require a comparison callback. |
| `SpatialModelEnum` | Keep the enum identity predicates and the existing delegation for deciding when geographic ranges apply. |
| `TopologicalDimensionEnum` | Keep the integer backing values, including `EMPTY = -1`, and the identity predicates. |
| `UnitTypeEnum` | Keep its string-backed angular and linear units. |

[The typed-constant change](https://github.com/longitude-one/spatial-core/commit/ab08697204fe009533a6c7896dffd668a2b9582a)
used a PHP 8.3 feature. The [WKB implementation](https://github.com/longitude-one/spatial-core/commit/4bd5605958a027078b8a67fb2fbf73258bb97af3)
already used enum cases in its private constant table. It preserves the distinction between an assigned code and a concrete WKB representation.
[PHP 8.2 added access to enum case `name` and `value` in constant expressions](https://wiki.php.net/rfc/fetch_property_in_const_expressions).
[PHP 8.3 added dynamic class constant and enum case fetch](https://www.php.net/manual/en/migration83.new-features.php).

PHP 8.4 property hooks, asymmetric property visibility and interface properties have no use in these stateless enums.
`array_find()`, `array_any()` and `array_all()` offer no simpler replacement for the existing matches, exact lookups or identity predicates.
The native `#[\Deprecated]` attribute can signal deprecation when an approved migration calls for it.
See the [PHP 8.4 migration guide](https://www.php.net/manual/en/migration84.new-features.php).

PHP 8.5 allows casts, closures and first-class callable conversions in constant expressions.
PHP 8.6 permits enum `__debugInfo()` and `#[\Override]` on enum cases that fulfil interface constant contracts.
Revisit those features if a future runtime floor permits them and an actual debugging or interface requirement emerges.
See the [PHP 8.5](https://www.php.net/manual/en/migration85.new-features.php) and [PHP 8.6](https://www.php.net/manual/en/migration86.new-features.php) migration guides.
