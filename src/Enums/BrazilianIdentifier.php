<?php

namespace Datalogix\GuardianBr\Enums;

use Datalogix\Guardian\Contracts\IdentifierType;
use Datalogix\GuardianBr\Rules\Cnpj;
use Datalogix\GuardianBr\Rules\Cpf;

enum BrazilianIdentifier: string implements IdentifierType
{
    case Cpf = 'cpf';
    case Cnpj = 'cnpj';

    public function label(): string
    {
        return __(match ($this) {
            self::Cpf => 'CPF',
            self::Cnpj => 'CNPJ',
        });
    }

    /**
     * Without the punctuation; the letters of an alphanumeric CNPJ in upper case.
     */
    public function normalize(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        return match ($this) {
            self::Cpf => (string) preg_replace('/[^0-9]/', '', $value),
            self::Cnpj => strtoupper((string) preg_replace('/[^0-9A-Za-z]/', '', $value)),
        };
    }

    public function rules(): array
    {
        return ['required', 'string', $this === self::Cpf ? new Cpf : new Cnpj];
    }

    /**
     * A document number is the one of the user.
     */
    public function canBeGenerated(): bool
    {
        return false;
    }

    public function field(): array
    {
        return [
            'type' => 'text',
            // An alphanumeric CNPJ has letters.
            'inputmode' => $this === self::Cpf ? 'numeric' : 'text',
            'autocomplete' => 'username',
            'placeholder' => $this === self::Cpf ? '000.000.000-00' : '00.000.000/0000-00',
            // An alphanumeric CNPJ has letters in its first 12 characters (`*`), never in the check digits.
            'mask' => $this === self::Cpf ? '999.999.999-99' : '**.***.***/****-99',
        ];
    }

    public function forgotPasswordDescription(): string
    {
        return match ($this) {
            self::Cpf => __("Enter your CPF and we'll send you a password reset link."),
            self::Cnpj => __("Enter your CNPJ and we'll send you a password reset link."),
        };
    }
}
