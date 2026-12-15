<?php

namespace Datalogix\GuardianBr\Tests\Concerns;

use Datalogix\Guardian\Actions\Register;
use Datalogix\Guardian\Guardian;
use Illuminate\Support\Facades\Validator;

trait RegistersUsers
{
    protected function registerUser(array $data): void
    {
        $data += ['name' => 'Test', 'password' => 'Secret-Pass-123!', 'password_confirmation' => 'Secret-Pass-123!'];

        app(Register::class)(Validator::validate($data, Register::rules()));

        Guardian::auth()->logout();
    }
}
