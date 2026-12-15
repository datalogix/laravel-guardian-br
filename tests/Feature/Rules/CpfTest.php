<?php

namespace Datalogix\GuardianBr\Tests\Feature\Rules;

use Datalogix\GuardianBr\Rules\Cpf;
use Illuminate\Support\Facades\Validator;

function validateCpf(string $cpf): \Illuminate\Contracts\Validation\Validator
{
    return Validator::make(['document' => $cpf], ['document' => [new Cpf]]);
}

test('a valid cpf passes', function (string $cpf) {
    expect(validateCpf($cpf)->fails())->toBeFalse();
})->with([
    'formatted' => ['529.982.247-25'],
    'unformatted' => ['52998224725'],
]);

test('an invalid cpf fails', function (string $cpf) {
    expect(validateCpf($cpf)->fails())->toBeTrue();
})->with([
    'wrong length' => ['1234'],
    'all repeated digits' => ['111.111.111-11'],
    'invalid check digit' => ['529.982.247-26'],
    'letters among the digits' => ['529a982b247c25'],
]);

test('the failure message', function () {
    expect(validateCpf('000')->errors()->get('document'))->toBe(['The document field must be a valid CPF.']);
});
