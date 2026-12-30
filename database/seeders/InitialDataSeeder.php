<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InitialDataSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@lsc.com');

        // Si el admin ya existe, no se toca su contraseña.
        $existing = \App\Models\User::where('email', $email)->first();
        if ($existing) {
            $existing->assignRole('admin');
            return;
        }

        // Contraseña desde ADMIN_PASSWORD o generada al azar en cada instalación.
        $password = env('ADMIN_PASSWORD') ?: Str::password(16);

        $admin = \App\Models\User::create([
            'email' => $email,
            'name' => 'Administrador LSC',
            'password' => Hash::make($password),
        ]);
        $admin->assignRole('admin');

        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Usuario admin: {$email}");
            $this->command?->warn("Contraseña generada: {$password}");
            $this->command?->warn('Guárdala y cámbiala al entrar. No se vuelve a mostrar.');
        }
    }
}
