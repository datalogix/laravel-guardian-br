<?php

namespace Datalogix\GuardianBr\Tests\Feature;

use Datalogix\Guardian\Fortress;
use Datalogix\GuardianBr\Tests\Concerns\RegistersUsers;

use function Orchestra\Testbench\Pest\defineEnvironment;

uses(RegistersUsers::class);

defineEnvironment(function () {
    $this->withFortresses(fn (): array => [Fortress::make()->basic()->registration()->identifierType('cnpj')->emailVerification(isRequired: false)]);
});

test('an alphanumeric cnpj is stored in upper case', function () {
    $this->registerUser(['identifier' => '12.abc.345/01de-35', 'email' => 'company@example.com']);

    $this->assertDatabaseHas('users', ['cnpj' => '12ABC34501DE35']);
});
