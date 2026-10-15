# Laravel Guardian BR

> Brazilian identifiers for [Laravel Guardian](https://github.com/datalogix/laravel-guardian): sign in with a CPF or a CNPJ, and their validation rules.

## Installation

```bash
composer require datalogix/laravel-guardian-br
```

Pick the identifier of a fortress, by its case or its value:

```php
use Datalogix\Guardian\Fortress;
use Datalogix\Guardian\Guardian;
use Datalogix\GuardianBr\Enums\BrazilianIdentifier;

Guardian::registerFortress(Fortress::make()->product()->default()->identifierKey(BrazilianIdentifier::Cpf));
// or ->identifierKey('cpf'), ->identifierKey('cnpj')
```

The `cpf` or `cnpj` column must exist on the users table. Sign-up then also asks for the e-mail, kept in the `email` column.

## Identifiers

| Case | Kept as | Field |
| --- | --- | --- |
| `BrazilianIdentifier::Cpf` | The 11 digits, without the punctuation | Numeric, with the `cpf` mask of tallkit |
| `BrazilianIdentifier::Cnpj` | The 14 characters, without the punctuation, the letters of an alphanumeric CNPJ in upper case | Text, with the `cnpj` mask of tallkit |

Users type them with or without the punctuation, and sign in whichever way they type them. Neither can be made up, so a user signing up with a social account is asked for it.

## Validation rules

The `Cpf` and `Cnpj` rules check the check digits, with or without punctuation (the CNPJ may have letters). Use them in your own forms too:

```php
use Datalogix\GuardianBr\Rules\Cnpj;
use Datalogix\GuardianBr\Rules\Cpf;

$request->validate(['cpf' => ['required', new Cpf], 'cnpj' => ['nullable', new Cnpj]]);
```

## Translations

The package comes in English and Brazilian Portuguese. Publish its lines to change them:

```bash
php artisan vendor:publish --tag=guardian-br-lang
```

## Testing

```bash
composer test
```

During development, the core is installed from `../laravel-guardian` through a path repository.
