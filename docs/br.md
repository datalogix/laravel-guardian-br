# Brazilian identifiers

> Brazilian identifiers for [Laravel Guardian](https://github.com/datalogix/laravel-guardian): log in with a CPF or a CNPJ, and their validation rules.

## Installation

```bash
composer require datalogix/laravel-guardian-br
```

There is no plugin to add: choose the [identifier](https://github.com/datalogix/laravel-guardian/blob/main/docs/fortresses.md#id-default-and-guard) of the fortress.

```php
use Datalogix\GuardianBr\Enums\BrazilianIdentifier;

Fortress::make()->product()->default()->identifierType(BrazilianIdentifier::Cpf);
```

- The package has no migration: add a unique `cpf` or `cnpj` column to the users table yourself.
- Registration still asks for the e-mail, kept in the `email` column.

## Identifiers

| Case                        | Value  | Kept as                                                      |
| --------------------------- | ------ | ------------------------------------------------------------ |
| `BrazilianIdentifier::Cpf`  | `cpf`  | The 11 digits                                                |
| `BrazilianIdentifier::Cnpj` | `cnpj` | The 14 characters, with letters (alphanumeric) in upper case |

Users may type them with or without punctuation. Whoever registers with a [social account](https://github.com/datalogix/laravel-guardian-oauth/blob/main/docs/oauth.md) is asked for it.

## Validation rules

They check the check digits, with or without punctuation:

```php
use Datalogix\GuardianBr\Rules\Cnpj;
use Datalogix\GuardianBr\Rules\Cpf;

$request->validate(['cpf' => ['required', new Cpf], 'cnpj' => ['nullable', new Cnpj]]);
```

## Phone numbers

With the [two-factor plugin](https://github.com/datalogix/laravel-guardian-two-factor/blob/main/docs/two-factor.md), a mobile number typed without the country code is taken as Brazilian (`55`), unless `guardian-two-factor.phone_country_code` (`GUARDIAN_TWO_FACTOR_PHONE_COUNTRY_CODE`) or the `phoneCountryCode` of a fortress says otherwise.

## Publishing

It publishes with [the tags of Guardian](https://github.com/datalogix/laravel-guardian/blob/main/docs/plugins.md#publishing), plus `guardian-br-lang`: it has no config.
