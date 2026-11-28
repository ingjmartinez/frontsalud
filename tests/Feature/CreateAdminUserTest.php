<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminUserTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_an_operator_can_create_an_account_with_a_hashed_password(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Nombre', 'Administración')
            ->expectsQuestion('Correo electrónico', 'ADMIN@example.com')
            ->expectsQuestion('Contraseña (mínimo 12 caracteres)', 'password-for-testing')
            ->expectsQuestion('Repite la contraseña', 'password-for-testing')
            ->assertSuccessful();

        $user = User::query()->sole();
        $this->assertSame('admin@example.com', $user->email);
        $this->assertTrue(Hash::check('password-for-testing', $user->password));
    }

    public function test_invalid_account_details_are_rejected(): void
    {
        $this->artisan('app:create-admin')
            ->expectsQuestion('Nombre', '')
            ->expectsQuestion('Correo electrónico', 'invalid')
            ->expectsQuestion('Contraseña (mínimo 12 caracteres)', 'short')
            ->expectsQuestion('Repite la contraseña', 'different')
            ->assertExitCode(2);
        $this->assertSame(0, User::query()->count());
    }

    public function test_existing_accounts_are_not_overwritten(): void
    {
        $existing = User::factory()->create(['email' => 'admin@example.com']);

        $this->artisan('app:create-admin')
            ->expectsQuestion('Nombre', 'Duplicate')
            ->expectsQuestion('Correo electrónico', $existing->email)
            ->expectsQuestion('Contraseña (mínimo 12 caracteres)', 'password-for-testing')
            ->expectsQuestion('Repite la contraseña', 'password-for-testing')
            ->assertExitCode(2);
        $this->assertSame($existing->name, $existing->fresh()->name);
        $this->assertSame(1, User::query()->count());
    }

    public function test_account_creation_cannot_run_unattended(): void
    {
        $this->artisan('app:create-admin', ['--no-interaction' => true])->assertExitCode(2);
        $this->assertSame(0, User::query()->count());
    }
}
