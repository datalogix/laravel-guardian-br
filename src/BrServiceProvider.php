<?php

namespace Datalogix\GuardianBr;

use Datalogix\Guardian\Support\Identifiers;
use Datalogix\GuardianBr\Enums\BrazilianIdentifier;
use Illuminate\Support\ServiceProvider;

class BrServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->callAfterResolving(Identifiers::class, fn (Identifiers $identifiers) => $identifiers
            ->add(BrazilianIdentifier::class));
    }

    public function boot(): void
    {
        // Like Guardian's: its own folder, as the files of both would have the same names.
        $this->loadJsonTranslationsFrom(__DIR__.'/../resources/lang');
        $this->loadJsonTranslationsFrom($this->app->langPath('vendor/guardian-br'));
        $this->publishes([
            __DIR__.'/../resources/lang' => $this->app->langPath('vendor/guardian-br'),
        ], 'guardian-br-lang');
    }
}
