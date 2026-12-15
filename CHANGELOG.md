# Change Log

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/)
and this project adheres to [Semantic Versioning](http://semver.org/).

## [2.0.0 2026-12-15]

### Added
- Per-day entry limit: `setMaxEntriesPerDay(int)` (default 100). When a day has more entries, only the first ones (by start time) are drawn, followed by a "More..." box; the text can be changed with `setMoreEntriesText(string)`
- Composer scripts `build-fonts` (also run on post-install/post-update) and `test`, backed by `tools/build-fonts.php`
- Tests for the per-day entry limit
- README sections on generating the TCPDF 7 font assets and on security considerations

### Changed
- **Breaking:** now requires tecnickcom/tcpdf ^7.0.33 (was ^6.10.1). TCPDF 7 renders through tc-lib-pdf and does not ship font files: projects using this library must generate the font assets after every `composer install`/`update` (see README, "TCPDF 7 font assets")
- Updated dev dependencies to current releases (codeception 5.4.0, phpunit 13.5.2, symfony 8.2.x)
- Rendering is visually equivalent to TCPDF 6; minor differences in font metrics are possible
- Day numbers are now drawn after the entries, so they stay visible on top of the entry boxes (new protected `drawDayNumbers()`)

### Fixed
- TCPDF SSRF advisory PKSA-2q83-1815-s24b / GHSA-w76r-cf73-c2vx (affects all TCPDF 6.x, unpatched there). This library never passed URLs to TCPDF, but Composer refused to install TCPDF 6.x
- Security advisories in the transitive dev dependency symfony/yaml (GHSA-2v3c-qxhr-7vpv, GHSA-hwfg-qwvh-2wfx, GHSA-4qpc-3hr4-r2p4, GHSA-9frc-8383-795m, GHSA-c2p3-7m5p-cv8x) by updating the lock file

## [1.0.16 2026-02-10]

### Added
- `setShowFullTime(bool)` option to always display full time format (e.g. 9:00 instead of 9) without 'h' suffix (from efectn/php-pdf-calendar fork)
- `overrideGridHeight(float)` option to manually set the grid height, useful when embedding the calendar in a larger PDF layout (from efectn/php-pdf-calendar fork)
- Tests for showFullTime and overrideGridHeight features

### Changed
- Nothing

### Fixed
- Added .claude/ to .gitignore

## [1.0.15 2026-02-10]

### Added
- Test dev dependencies (codeception/codeception, codeception/module-asserts)
- Test for >7 categories with two-line long category names

### Changed
- Nothing

### Fixed
- Category legend boxes now have equal heights per row when some category names wrap to two lines
- Removed white space gap between calendar grid and category legend

## [1.0.14 2026-02-10]

### Added
- Nothing

### Changed
- Nothing

### Fixed
- Legend overlapping last row of calendar days when more than 7 categories are displayed [#6](https://github.com/a-schild/pdfcalendarbuilder/issues/6)
- Missing $ prefix on variable in ColorNames::html2html() causing fatal error when withDash=true
- Hex color values not zero-padded in ColorNames::html2html() (e.g. rgb(0,0,255) produced "00ff" instead of "0000ff")
- usort() comparator in sortEntries() returning bool instead of int (PHP 8.0+ compliance)

## [1.0.13 2026-01-15]

### Added
- Nothing

### Changed
- Upgraded php to 8.2+
- Upgrade tcpdf dependency to 6.10.1+
- Added categories variable for 8.2 syntax compliance

## [1.0.12 2025-09-17]

### Added
- Nothing

### Changed
- Upgrade tcpdf dependency to 6.10+

### Fixed

- None