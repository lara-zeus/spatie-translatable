<p align="center">
<a href="https://larazeus.com"><img src="https://larazeus.com/images/lara-zeus-spatie-translatable.webp?v=1" /></a>
</p>

<h4 align="center">Lara Zeus Translatable is Filament support for Spatie's Laravel Translatable package.</h4>

<p align="center">

[![Latest Version on Packagist](https://img.shields.io/packagist/v/lara-zeus/spatie-translatable.svg?style=flat-square)](https://packagist.org/packages/lara-zeus/spatie-translatable)
[![Code Style](https://img.shields.io/github/actions/workflow/status/lara-zeus/spatie-translatable/fix-php-code-style-issues.yml?label=code-style&flat-square)](https://github.com/lara-zeus/spatie-translatable/actions?query=workflow%3Afix-php-code-style-issues+branch%3A2.x)
[![Total Downloads](https://img.shields.io/packagist/dt/lara-zeus/spatie-translatable.svg?style=flat-square)](https://packagist.org/packages/lara-zeus/spatie-translatable)
[![Total Downloads](https://img.shields.io/github/stars/lara-zeus/spatie-translatable?style=flat-square)](https://github.com/lara-zeus/spatie-translatable)

</p>

> [!IMPORTANT]  
> This plugin is for Filament v4 (`v1.x`) and v5 (`v2.x`). If you're looking for Filament v3 support, please check the [translatable](https://github.com/lara-zeus/translatable) repository.

## Support Filament

<a href="https://github.com/sponsors/danharrin">
<img alt="filament-logo" src="https://larazeus.com/images/filament-sponsor-banner.webp">
</a>

## Versions

| Plugin Version | Filament Version |
| --- |------------------|
| `v1.x` | `v4.x`           |
| `v2.x` | `v5.x`           |

## Introduction

This repository is a fork of the [Filament Spatie Laravel Translatable plugin](https://github.com/filamentphp/spatie-laravel-translatable-plugin), [Lara Zeus](https://larazeus.com).

Our objective is to address existing issues, introduce additional features, and enhance the overall functionality of the plugin.

We are committed to providing ongoing improvements and welcome contributions and suggestions from the community.

## Features

- 🔥 Using Spatie translatable package
- 🔥 Default translatable locales & custom locale labels
- 🔥 Locale Switcher with optional session persistence
- 🔥 Support for create, edit, list, view, and manage pages
- 🔥 Optional validation across all configured locales (`validateAllLocales()`)
- 🔥 Optional fallback locale support (`useFallbackLocale()`)
- 🔥 Optional translatable field icons (`showIcon()`)
- 🔥 Setting the translatable locales for a particular resource
- 🔥 Translating relationships in forms and relation managers

## Full Documentation

> Visit our website to get the complete documentation: https://larazeus.com/docs/spatie-translatable

### Important Note on Using the Locale Switcher

Please be aware that there are some known limitations when using the locale switcher with certain complex field types.

To avoid potential issues, we recommend disabling the locale switcher and using the specified field types instead.

#### Available Components for Translatable Fields:

* https://filamentphp.com/plugins/solution-forest-translate-field
* https://filamentphp.com/plugins/mvenghaus-translatable-inline
* https://filamentphp.com/plugins/outerweb-translatable-fields
* https://filamentphp.com/plugins/34ml-translatable-field

You can also create your own custom fields. Please refer to the following example:

* https://github.com/lara-zeus/chaos/blob/1.x/src/Forms/Components/MultiLang.php

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on recent changes.

## Support
available support channels:
* open an issue on [GitHub](https://github.com/lara-zeus/spatie-translatable/issues)
* Email us using the [contact center](https://larazeus.com/contact-us)

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security

If you find any security-related issues, please email info@larazeus.com instead of using the issue tracker.

## Credits

-   [Dan Harrin](https://github.com/danharrin)
-   [php coder](https://github.com/atmonshi)
-   [Mohamed Sabil](https://github.com/mohamedsabil83)
-   [All Contributors](../../contributors)

## License

The MIT License (MIT). Please have a look at [License File](LICENSE.md) for more information.
