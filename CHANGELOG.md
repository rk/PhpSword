# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [0.2.6] - 2026-06-13

Feature parity with PySword 0.2.6.

### Added

- PHP 8.4 dev toolchain: PHPUnit, PHPStan, and PHP-CS-Fixer with Composer scripts.
- PSR-4 autoload under `rk\PhpSword\` namespace.
- API stub classes mirroring PySword's public surface for compile-time test scaffolding.
- PHPUnit port of all upstream PySword test cases plus a KJV integration test.
- `DownloadBibles` helper to fetch SWORD module fixtures on demand.
- CI workflow, `.gitattributes` export-ignore rules, and local `_doc/wiki` documentation.
- Full PySword runtime port: `Canons`, `BibleStructure`, module readers (ztext/rawtext),
  `SwordModules`, cleaners (OSIS/GBF/ThML), and Sapphire II cipher.

### Changed

- Phase 2 implementation replaces Phase 1 stubs; all non-skipped tests assert real behavior.
- CI downloads bible fixtures before running the integration test group.
- FinPR `testLoadFinprZip` expected verse text captured from the downloaded module
  (includes trailing space present in the module data; PySword runtime matches).

### Known limitations

- **ChiPinyin fixture unavailable:** `testLoadChipinyinZip` remains skipped. The CrossWire/Xiphos
  FTP mirror (`ftp://ftp.xiphos.org/zip/chipinyin.zip`) is unreachable and no working HTTP mirror
  was found, so `chipinyin.zip` cannot be downloaded and the test cannot be repaired until a
  substitute source is identified.

### Why

Phase 1 established the development foundation and a faithful test specification
translated from PySword. Phase 2 delivers feature parity with PySword so SWORD
modules can be read natively in PHP without changing the frozen test harness.
