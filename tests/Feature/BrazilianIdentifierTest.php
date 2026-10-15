<?php

namespace Datalogix\GuardianBr\Tests\Feature;

use Datalogix\Guardian\Actions\Login;
use Datalogix\Guardian\Actions\SignUp;
use Datalogix\Guardian\Exceptions\SignUpException;
use Datalogix\Guardian\Fortress;
use Datalogix\Guardian\Guardian;
use Datalogix\GuardianBr\Enums\BrazilianIdentifier;
use Datalogix\GuardianBr\Rules\Cnpj;
use Datalogix\GuardianBr\Rules\Cpf;
use Datalogix\GuardianBr\Tests\TestCase;
use Datalogix\GuardianPluginKit\Testing\Attributes\WithFortresses;
use Illuminate\Support\Facades\Validator;
use PHPUnit\Framework\Attributes\DataProvider;

class BrazilianIdentifierTest extends TestCase
{
    protected function withCpf(): array
    {
        return [Fortress::make()->basic()->signUp()->identifierKey('cpf')->emailVerification(isRequired: false)];
    }

    protected function withCnpj(): array
    {
        return [Fortress::make()->basic()->signUp()->identifierKey('cnpj')->emailVerification(isRequired: false)];
    }

    public function test_a_fortress_finds_them_by_their_value(): void
    {
        $this->assertSame(BrazilianIdentifier::Cpf, Fortress::make()->identifierKey('cpf')->getIdentifierKey());
        $this->assertSame(BrazilianIdentifier::Cnpj, Fortress::make()->identifierKey(BrazilianIdentifier::Cnpj)->getIdentifierKey());
    }

    public function test_their_rules_check_the_document(): void
    {
        $this->assertTrue(collect(BrazilianIdentifier::Cpf->rules())->contains(fn ($rule) => $rule instanceof Cpf));
        $this->assertTrue(collect(BrazilianIdentifier::Cnpj->rules())->contains(fn ($rule) => $rule instanceof Cnpj));
        $this->assertContains('confirmed', BrazilianIdentifier::Cpf->rules(['confirmed']));
    }

    public static function normalizedValues(): array
    {
        return [
            'formatted CPF' => [BrazilianIdentifier::Cpf, '529.982.247-25', '52998224725'],
            'CPF with spaces' => [BrazilianIdentifier::Cpf, ' 529 982 247 25 ', '52998224725'],
            'formatted CNPJ' => [BrazilianIdentifier::Cnpj, '11.222.333/0001-81', '11222333000181'],
            'alphanumeric CNPJ in lower case' => [BrazilianIdentifier::Cnpj, '12.abc.345/01de-35', '12ABC34501DE35'],
        ];
    }

    #[DataProvider('normalizedValues')]
    public function test_they_are_normalized(BrazilianIdentifier $identifier, string $typed, string $normalized): void
    {
        $this->assertSame($normalized, $identifier->normalize($typed));
    }

    public function test_a_value_that_is_not_text_is_left_as_it_is(): void
    {
        $this->assertNull(BrazilianIdentifier::Cpf->normalize(null));
    }

    public function test_they_cannot_be_made_up(): void
    {
        $this->assertFalse(BrazilianIdentifier::Cpf->canBeGenerated());
        $this->assertFalse(BrazilianIdentifier::Cnpj->canBeGenerated());
    }

    public function test_their_field_is_masked_and_translated(): void
    {
        app()->setLocale('pt_BR');

        $field = BrazilianIdentifier::Cpf->field();

        $this->assertSame('cpf', $field['mask']);
        $this->assertSame('numeric', $field['inputmode']);
        $this->assertSame('000.000.000-00', $field['placeholder']);
        $this->assertSame('Informe seu CPF e enviaremos um link para redefinir sua senha.', $field['forgotPasswordDescription']);
        $this->assertSame('text', BrazilianIdentifier::Cnpj->field()['inputmode']);
    }

    protected function signUp(array $data): void
    {
        $data += ['name' => 'Test', 'password' => 'Secret-Pass-123!', 'password_confirmation' => 'Secret-Pass-123!', 'terms' => true];

        app(SignUp::class)(Validator::validate($data, SignUp::rules()));

        Guardian::auth()->logout();
    }

    #[WithFortresses('withCpf')]
    public function test_a_cpf_is_stored_by_its_digits_and_taken_whichever_way_it_is_typed(): void
    {
        $this->signUp(['login' => '529.982.247-25', 'email' => 'first@example.com']);

        $this->assertDatabaseHas('users', ['cpf' => '52998224725']);

        try {
            $this->signUp(['login' => '52998224725', 'email' => 'second@example.com']);
            $this->fail('The CPF was taken twice.');
        } catch (SignUpException $exception) {
            $this->assertSame(__('validation.unique', ['attribute' => BrazilianIdentifier::Cpf->label()]), $exception->errors()['login'][0]);
        }
    }

    #[WithFortresses('withCpf')]
    public function test_an_invalid_cpf_is_refused(): void
    {
        $this->assertTrue(Validator::make(['login' => '529.982.247-26'], ['login' => BrazilianIdentifier::Cpf->rules()])->fails());
    }

    #[WithFortresses('withCnpj')]
    public function test_an_alphanumeric_cnpj_is_stored_in_upper_case(): void
    {
        $this->signUp(['login' => '12.abc.345/01de-35', 'email' => 'company@example.com']);

        $this->assertDatabaseHas('users', ['cnpj' => '12ABC34501DE35']);
    }

    #[WithFortresses('withCpf')]
    public function test_a_cpf_signs_in_whichever_way_it_is_typed(): void
    {
        $this->signUp(['login' => '52998224725', 'email' => 'first@example.com']);

        foreach (['529.982.247-25', '52998224725'] as $typed) {
            app(Login::class)(['login' => $typed, 'password' => 'Secret-Pass-123!']);

            $this->assertTrue(Guardian::isAuthenticated(), $typed);
            Guardian::auth()->logout();
        }
    }
}
