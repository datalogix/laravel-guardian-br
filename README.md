# Laravel Guardian BR

> Brazilian identifiers for [Laravel Guardian](https://github.com/datalogix/laravel-guardian): log in with a CPF or a CNPJ, and their validation rules.

```bash
composer require datalogix/laravel-guardian-br
```

Installation, options and pages: **[docs](https://github.com/datalogix/laravel-guardian/blob/main/docs/plugins/br.md)**

## Testing

```bash
composer test     # Pest
XDEBUG_MODE=coverage vendor/bin/pest --coverage --min=100   # the coverage CI requires
composer lint     # Pint (--test), PHPStan and Rector (--dry-run)
composer format   # applies Rector and Pint
```

During development, the core is installed from `../laravel-guardian` through a path repository; without that directory, as in CI, it comes from Packagist.
