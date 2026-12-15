<?php

namespace Datalogix\GuardianBr\Tests\Feature;

use Datalogix\Guardian\Actions\Login;
use Datalogix\Guardian\Exceptions\RegistrationException;
use Datalogix\Guardian\Fortress;
use Datalogix\Guardian\Guardian;
use Datalogix\GuardianBr\Enums\BrazilianIdentifier;
use Datalogix\GuardianBr\Tests\Concerns\RegistersUsers;

use function Orchestra\Testbench\Pest\defineEnvironment;

uses(RegistersUsers::class);

defineEnvironment(function () {
    $this->withFortresses(fn (): array => [Fortress::make()->basic()->registration()->identifierType('cpf')->emailVerification(isRequired: false)]);
});

test('a cpf is stored by its digits and taken whichever way it is typed', function () {
    $this->registerUser(['identifier' => '529.982.247-25', 'email' => 'first@example.com']);

    $this->assertDatabaseHas('users', ['cpf' => '52998224725']);

    expect(fn () => $this->registerUser(['identifier' => '52998224725', 'email' => 'second@example.com']))
        ->toThrow(function (RegistrationException $exception) {
            expect($exception->errors()['identifier'][0])->toBe(__('validation.unique', ['attribute' => BrazilianIdentifier::Cpf->label()]));
        });
});

test('a cpf logs in whichever way it is typed', function () {
    $this->registerUser(['identifier' => '52998224725', 'email' => 'first@example.com']);

    foreach (['529.982.247-25', '52998224725'] as $typed) {
        app(Login::class)(['identifier' => $typed, 'password' => 'Secret-Pass-123!']);

        $this->assertTrue(Guardian::isAuthenticated(), $typed);
        Guardian::auth()->logout();
    }
});
