<?php

namespace Datalogix\GuardianBr\Tests\Unit;

use Datalogix\Guardian\Testing\Concerns\ChecksPageTranslations;
use PHPUnit\Framework\TestCase;

class TranslationsTest extends TestCase
{
    use ChecksPageTranslations;

    protected static function packagePath(): string
    {
        return dirname(__DIR__, 2);
    }

    protected static function knownPageLines(): array
    {
        return [];
    }

    protected static function knownViewLines(): array
    {
        return [];
    }

    protected static function knownPhpLines(): array
    {
        return ['The :attribute field must be a valid CPF.', "Enter your CNPJ and we'll send you a password reset link."];
    }
}
