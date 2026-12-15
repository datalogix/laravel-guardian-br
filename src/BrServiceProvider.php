<?php

namespace Datalogix\GuardianBr;

use Datalogix\Guardian\Guardian;
use Datalogix\Guardian\Support\Plugins\RegistersPluginFiles;
use Datalogix\GuardianBr\Enums\BrazilianIdentifier;
use Illuminate\Support\ServiceProvider;

class BrServiceProvider extends ServiceProvider
{
    use RegistersPluginFiles;

    public function register(): void
    {
        $this->registerPluginFiles('guardian-br', dirname(__DIR__));

        Guardian::registerIdentifiers(BrazilianIdentifier::class);
    }

    public function boot(): void
    {
        // After every register(): the config of laravel-guardian-two-factor is merged by then, and what the
        // application set is kept.
        if (blank(config('guardian-two-factor.phone_country_code'))) {
            config(['guardian-two-factor.phone_country_code' => '55']);
        }
    }
}
