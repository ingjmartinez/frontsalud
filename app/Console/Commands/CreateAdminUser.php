<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

#[Signature('app:create-admin')]
#[Description('Crea una cuenta para acceder al panel administrativo de Front Salud')]
class CreateAdminUser extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Ejecuta php artisan app:create-admin de forma interactiva para introducir la contraseña.');

            return self::INVALID;
        }

        $data = [
            'name' => trim((string) $this->ask('Nombre')),
            'email' => Str::lower(trim((string) $this->ask('Correo electrónico'))),
            'password' => $this->secret('Contraseña (mínimo 12 caracteres)'),
            'password_confirmation' => $this->secret('Repite la contraseña'),
        ];
        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class, 'email')],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::INVALID;
        }

        User::query()->create($validator->safe()->only(['name', 'email', 'password']));
        $this->info('Cuenta creada. Ya puedes iniciar sesión en el panel administrativo.');

        return self::SUCCESS;
    }
}
