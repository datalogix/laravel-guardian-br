<?php

namespace Datalogix\GuardianBr\Tests\Feature\Rules;

use Datalogix\GuardianBr\Rules\Cnpj;
use Illuminate\Support\Facades\Validator;

function validateCnpj(string $cnpj): \Illuminate\Contracts\Validation\Validator
{
    return Validator::make(['document' => $cnpj], ['document' => [new Cnpj]]);
}

test('a valid cnpj passes', function (string $cnpj) {
    expect(validateCnpj($cnpj)->fails())->toBeFalse();
})->with([
    'formatted' => ['11.222.333/0001-81'],
    'unformatted' => ['11222333000181'],
    'alphanumeric' => ['12.ABC.345/01DE-35'],
    'alphanumeric in lower case' => ['12abc34501de35'],
]);

test('an invalid cnpj fails', function (string $cnpj) {
    expect(validateCnpj($cnpj)->fails())->toBeTrue();
})->with([
    'wrong length' => ['1234'],
    'all repeated characters' => ['11.111.111/1111-11'],
    'invalid check digit' => ['11.222.333/0001-82'],
    // 14 characters, not all repeated, but the check digits are letters.
    'non-digit check digits' => ['112223330001AB'],
    'characters other than the usual punctuation' => ['11.222.333/0001-81#'],
]);

test('the failure message', function () {
    expect(validateCnpj('000')->errors()->get('document'))->toBe(['The document field must be a valid CNPJ.']);
});
