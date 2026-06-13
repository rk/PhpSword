# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- PHP 8.4 dev toolchain: PHPUnit, PHPStan, and PHP-CS-Fixer with Composer scripts.
- PSR-4 autoload under `rk\PhpSword\` namespace.
- API stub classes mirroring PySword's public surface for compile-time test scaffolding.
- PHPUnit port of all upstream PySword test cases plus a KJV integration test.
- `DownloadBibles` helper to fetch SWORD module fixtures on demand.
- CI workflow, `.gitattributes` export-ignore rules, and local `_doc/wiki` documentation.

### Why

Phase 1 establishes the development foundation and a faithful test specification
translated from PySword. Implementation tests are intentionally skipped so Phase 2
can focus on feature parity without rework of the test harness.
