<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class CreateChurchDev extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'church:create-dev';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer le compte administrateur Dev protégé';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (User::query()->where('is_dev', true)->orWhere('name', 'Dev')->exists()) {
            $this->error('Le compte Dev existe déjà.');

            return self::FAILURE;
        }

        $email = trim((string) $this->ask('Adresse e-mail du compte Dev'));
        $password = (string) $this->secret('Mot de passe du compte Dev');

        $validator = Validator::make([
            'email' => $email,
            'password' => $password,
        ], [
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'max:255'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $this->callSilent('db:seed', [
            '--class' => RolePermissionSeeder::class,
        ]);
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $dev = User::forceCreate([
            'name' => 'Dev',
            'email' => $email,
            'password' => $password,
            'is_active' => true,
            'is_dev' => true,
            'must_change_password' => false,
        ]);
        $dev->syncRoles(['Dev']);
        $dev->syncPermissions(Permission::all());

        $this->info('Le compte Dev a été créé.');

        return self::SUCCESS;
    }
}
