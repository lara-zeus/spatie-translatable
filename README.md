<p align="center">
  <a href="https://larazeus.com/spatie-translatable">
    <img src="https://larazeus.com/images/lara-zeus-spatie-translatable.webp?v=1" alt="Lara Zeus Spatie Translatable" />
  </a>
</p>

<h3 align="center">Filament support for Spatie's Laravel Translatable package.</h3>

<p align="center">
  <a href="https://demo.larazeus.com">Live Demo</a>
  ·
  <a href="https://larazeus.com/docs/spatie-translatable">Documentation</a>
  ·
  <a href="https://github.com/lara-zeus/spatie-translatable/issues">Report Issue</a>
</p>

<p align="center">

[![Latest Version on Packagist](https://img.shields.io/packagist/v/lara-zeus/spatie-translatable.svg?style=flat-square)](https://packagist.org/packages/lara-zeus/spatie-translatable)
[![Tests](https://img.shields.io/github/actions/workflow/status/lara-zeus/spatie-translatable/run-tests.yml?label=tests&style=flat-square&branch=2.x)](https://github.com/lara-zeus/spatie-translatable/actions?query=workflow%3Arun-tests+branch%3A2.x)
[![Code Style](https://img.shields.io/github/actions/workflow/status/lara-zeus/spatie-translatable/fix-php-code-style-issues.yml?label=code-style&style=flat-square&branch=2.x)](https://github.com/lara-zeus/spatie-translatable/actions?query=workflow%3Afix-php-code-style-issues+branch%3A2.x)
[![Total Downloads](https://img.shields.io/packagist/dt/lara-zeus/spatie-translatable.svg?style=flat-square)](https://packagist.org/packages/lara-zeus/spatie-translatable)
[![Total Stars](https://img.shields.io/github/stars/lara-zeus/spatie-translatable?style=flat-square)](https://github.com/lara-zeus/spatie-translatable)
[![Plumb score](https://plumbphp.dev/badges/lara-zeus/spatie-translatable/composite.svg)](https://plumbphp.dev/lara-zeus/spatie-translatable)

</p>

<p align="center">
  <em>If you find Spatie Translatable useful, please consider giving it a star ⭐</em>
</p>

---

## Table of Contents

- [Overview](#overview)
- [Support Filament](#support-filament)
- [Features](#features)
- [Compatibility & Requirements](#compatibility--requirements)
- [Quick Start](#quick-start)
- [Testing & Quality Checks](#testing--quality-checks)
- [Support & Community](#support--community)
- [Contributing & Security](#contributing--security)
- [Credits & License](#credits--license)

---

## Overview

**Lara Zeus Spatie Translatable** is built on the [TALL stack](https://tallstack.dev/) and [Filament](https://filamentphp.com). It is a maintained fork of the [Filament Spatie Laravel Translatable plugin](https://github.com/filamentphp/spatie-laravel-translatable-plugin) that adds multi-locale editing, validation, and relationship translation support for `spatie/laravel-translatable`.

> [!IMPORTANT]
> This plugin is for Filament v4 (`v1.x`) and v5 (`v2.x`). If you're looking for Filament v3 support, please check the [translatable](https://github.com/lara-zeus/translatable) repository.

---

## Support Filament

<a href="https://github.com/sponsors/danharrin">
  <img alt="Sponsor Filament" src="https://larazeus.com/images/filament-sponsor-banner.webp" />
</a>

---

## Features

### Locale Management
- **Default & Custom Locale Labels** — Configure default translatable locales and customize locale display labels.
- **Locale Switcher** — Header action with optional session persistence (`persist()`).
- **Per-Resource Locales** — Override `getTranslatableLocales()` and `getDefaultTranslatableLocale()` on any resource.
- **Translatable Field Icons** — Optional indicator icons on translatable fields (`showIcon()`).

### Pages, Validation & Relationships
- **Full Resource Page Support** — Works across `ListRecords`, `CreateRecord`, `EditRecord`, `ViewRecord`, and `ManageRecords`.
- **All-Locale Validation** — Optional validation across all configured locales (`validateAllLocales()`).
- **Fallback Locale Support** — Optional fallback locale resolution (`useFallbackLocale()`).
- **Relationship Translation** — Supports translating related models in forms, repeaters, and relation managers.

---

## Compatibility & Requirements

| Spatie Translatable Version | Filament Version |
| :--- | :--- |
| `v2.x` | `v5.x` |
| `v1.x` | `v4.x` |

- **PHP**: `^8.1`
- **Extensions**: `ext-intl`

---

## Quick Start

> [!TIP]
> Want a pre-configured starter project? Check out the [Zeus Starter Kit](https://github.com/lara-zeus/zeus).

### 1. Install via Composer

```bash
composer require lara-zeus/spatie-translatable
```

### 2. Register the Plugin in Your Filament Panel

Add `SpatieTranslatablePlugin::make()` to your panel provider (e.g. `AdminPanelProvider`):

```php
use LaraZeus\SpatieTranslatable\SpatieTranslatablePlugin;

->plugin(
    SpatieTranslatablePlugin::make()
        ->defaultLocales(['en', 'ar'])
)
```

### 3. Apply the `Translatable` Trait

Apply `LaraZeus\SpatieTranslatable\Resources\Concerns\Translatable` to your resource and the corresponding page `Translatable` trait plus `LocaleSwitcher::make()` to your resource pages.

For full configuration, relationship translation, and customization options, see the **[Full Documentation](https://larazeus.com/docs/spatie-translatable)**.

---

## Testing & Quality Checks

To run the test suite, static analysis, and code-style checks locally:

```bash
# Run Pest test suite
vendor/bin/pest

# Run PHPStan / Larastan static analysis
vendor/bin/phpstan analyse

# Check & format code style with Laravel Pint
vendor/bin/pint
```

---

## Support & Community

- **Documentation**: [larazeus.com/docs/spatie-translatable](https://larazeus.com/docs/spatie-translatable)
- **Live Demo**: [demo.larazeus.com](https://demo.larazeus.com)
- **GitHub Issues**: [Open an issue](https://github.com/lara-zeus/spatie-translatable/issues)
- **Contact**: [larazeus.com/contact-us](https://larazeus.com/contact-us)

---

## Contributing & Security

- **Changelog**: See [CHANGELOG.md](CHANGELOG.md) for recent releases and changes.
- **Contributing**: See [CONTRIBUTING.md](CONTRIBUTING.md) for guidelines on submitting pull requests.
- **Security**: If you discover a security vulnerability, please email `info@larazeus.com` instead of using the public issue tracker.

---

## Credits & License

- [Dan Harrin](https://github.com/danharrin)
- [Lara Zeus](https://github.com/atmonshi)
- [Mohamed Sabil](https://github.com/mohamedsabil83)
- [All Contributors](../../contributors)

Licensed under the **MIT License**. See [LICENSE.md](LICENSE.md) for details.
