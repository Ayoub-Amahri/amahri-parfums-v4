<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description = 'Créer un compte administrateur';

    public function handle()
    {
        $name = trim((string) $this->ask('Nom'));
        $email = trim((string) $this->ask('Email'));

        if (
            $name === '' ||
            strlen($name) > 255 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 255
        ) {
            $this->error('Informations invalides.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Cet email est déjà utilisé.');
            return self::FAILURE;
        }

        $password = (string) $this->secret('Mot de passe');
        $confirmation = (string) $this->secret('Confirmer le mot de passe');

        if (
            strlen($password) < 12 ||
            strlen($password) > 72 ||
            $password !== $confirmation
        ) {
            $this->error('Mot de passe invalide ou différent.');
            return self::FAILURE;
        }

        $admin = new User();
        $admin->name = $name;
        $admin->email = $email;
        $admin->password = Hash::make($password);
        $admin->is_admin = true;
        $admin->save();

        $this->info('Administrateur créé avec succès.');

        return self::SUCCESS;
    }
}