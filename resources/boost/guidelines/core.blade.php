## Laravel Guardian BR

`datalogix/laravel-guardian-br` registers the Brazilian identifiers (CPF, CNPJ) with Guardian, and their validation rules. It is not a plugin: there is nothing to add with `->plugin()`.

- A fortress logs in with one through `->identifierType(BrazilianIdentifier::Cpf)` (or `'cpf'`, `'cnpj'`); the `cpf` or `cnpj` column must exist on the users table. Registration then also asks for the e-mail.
- Values are kept without punctuation (a CNPJ's letters in upper case); users type them with or without it.
- Use `new Cpf` and `new Cnpj` (`Datalogix\GuardianBr\Rules`) in the application's own forms.
- With the two-factor plugin, numbers typed without `+55` are taken as Brazilian (`guardian-two-factor.phone_country_code` is set to `55`).

@verbatim
```php
use Datalogix\GuardianBr\Enums\BrazilianIdentifier;

Fortress::make()->product()->default()->identifierType(BrazilianIdentifier::Cpf);
```
@endverbatim
