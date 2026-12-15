<?php

namespace Datalogix\GuardianBr\Tests\Feature;

use Datalogix\GuardianBr\BrServiceProvider;

test('numbers without a country code are taken as brazilian', function () {
    expect(config('guardian-two-factor.phone_country_code'))->toBe('55');
});

test('the code the application sets is kept', function () {
    config(['guardian-two-factor.phone_country_code' => '351']);

    (new BrServiceProvider($this->app))->boot();

    expect(config('guardian-two-factor.phone_country_code'))->toBe('351');
});
