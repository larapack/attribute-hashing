# Changelog

All notable changes to `larapack/attribute-hashing` are documented in this file.

## [1.1.0] - Unreleased

### Added
- Support for Laravel 6 – 10 and PHP 7.2 – 8.3.
- A guide for moving to Laravel's built-in `hashed` cast (Laravel 10+).
- Test suite and GitHub Actions CI for Laravel 6 – 10.
- README badges, compatibility table, CHANGELOG and CONTRIBUTING guide.

### Fixed
- Values that are already hashed are no longer hashed a second time.
- `null` values are no longer hashed.
- The `Manipulateable` check now also finds the trait when a parent model uses it.
- Uses the `Hash` facade class directly instead of relying on the `Hash` alias.

### Changed
- Requires `larapack/attribute-manipulation` ^1.1.
- The class now lives in `src/Hashable.php` with a standard PSR-4 autoloader. The namespace is unchanged.

## [1.0.0] - 2016-03-04

- Initial release.
