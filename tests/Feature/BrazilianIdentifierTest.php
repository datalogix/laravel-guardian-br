<?php

namespace Datalogix\GuardianBr\Tests\Feature;

use Datalogix\Guardian\Fortress;
use Datalogix\GuardianBr\Enums\BrazilianIdentifier;
use Datalogix\GuardianBr\Rules\Cnpj;
use Datalogix\GuardianBr\Rules\Cpf;

test('a fortress finds them by their value', function () {
    expect(Fortress::make()->identifierType('cpf')->getIdentifierType())->toBe(BrazilianIdentifier::Cpf)
        ->and(Fortress::make()->identifierType(BrazilianIdentifier::Cnpj)->getIdentifierType())->toBe(BrazilianIdentifier::Cnpj);
});

test('their rules check the document', function () {
    expect(collect(BrazilianIdentifier::Cpf->rules())->contains(fn ($rule) => $rule instanceof Cpf))->toBeTrue()
        ->and(collect(BrazilianIdentifier::Cnpj->rules())->contains(fn ($rule) => $rule instanceof Cnpj))->toBeTrue();
});

test('they are normalized', function (BrazilianIdentifier $identifier, string $typed, string $normalized) {
    expect($identifier->normalize($typed))->toBe($normalized);
})->with([
    'formatted CPF' => [BrazilianIdentifier::Cpf, '529.982.247-25', '52998224725'],
    'CPF with spaces' => [BrazilianIdentifier::Cpf, ' 529 982 247 25 ', '52998224725'],
    'formatted CNPJ' => [BrazilianIdentifier::Cnpj, '11.222.333/0001-81', '11222333000181'],
    'alphanumeric CNPJ in lower case' => [BrazilianIdentifier::Cnpj, '12.abc.345/01de-35', '12ABC34501DE35'],
]);

test('a value that is not text is left as it is', function () {
    expect(BrazilianIdentifier::Cpf->normalize(null))->toBeNull();
});

test('they cannot be made up', function () {
    expect(BrazilianIdentifier::Cpf->canBeGenerated())->toBeFalse()
        ->and(BrazilianIdentifier::Cnpj->canBeGenerated())->toBeFalse();
});

test('their field is masked and translated', function () {
    app()->setLocale('pt_BR');

    $field = BrazilianIdentifier::Cpf->field();

    expect($field['mask'])->toBe('999.999.999-99')
        ->and($field['inputmode'])->toBe('numeric')
        ->and($field['placeholder'])->toBe('000.000.000-00')
        ->and(BrazilianIdentifier::Cpf->forgotPasswordDescription())->toBe('Informe seu CPF e enviaremos um link para redefinir sua senha.')
        ->and(BrazilianIdentifier::Cnpj->field()['inputmode'])->toBe('text')
        ->and(BrazilianIdentifier::Cnpj->field()['mask'])->toBe('**.***.***/****-99');
});
