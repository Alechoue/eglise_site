<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nom')
                    ->required(),
                TextInput::make('email')
                    ->label('E-mail')
                    ->email()
                    ->required(),
                TextInput::make('password')
                    ->label('Mot de passe provisoire')
                    ->password()
                    ->dehydrateStateUsing(fn ($state) => filled($state) ? bcrypt($state) : null)
                    ->dehydrated(fn ($state) => filled($state))
                    ->minLength(12)
                    ->required(fn (string $operation): bool => $operation === 'create'),
                Select::make('role')
                    ->label('Profil')
                    ->options(function () {
                        $query = Role::query();

                        if (! auth()->user()->is_dev) {
                            $query->where('name', '!=', 'Dev');
                        }

                        return $query->pluck('name', 'name');
                    })
                    ->required(),
                CheckboxList::make('permissions')
                    ->label('Droits supplémentaires')
                    ->options([
                        'events.view' => 'Événements — Voir',
                        'events.create' => 'Événements — Créer',
                        'events.update' => 'Événements — Modifier',
                        'events.delete' => 'Événements — Supprimer',
                        'announcements.view' => 'Annonces — Voir',
                        'announcements.create' => 'Annonces — Créer',
                        'announcements.update' => 'Annonces — Modifier',
                        'announcements.delete' => 'Annonces — Supprimer',
                        'sermons.view' => 'Prédications — Voir',
                        'sermons.create' => 'Prédications — Créer',
                        'sermons.update' => 'Prédications — Modifier',
                        'sermons.delete' => 'Prédications — Supprimer',
                        'albums.view' => 'Albums — Voir',
                        'albums.create' => 'Albums — Créer',
                        'albums.update' => 'Albums — Modifier',
                        'albums.delete' => 'Albums — Supprimer',
                        'photos.view' => 'Photos — Voir',
                        'photos.create' => 'Photos — Créer',
                        'photos.update' => 'Photos — Modifier',
                        'photos.delete' => 'Photos — Supprimer',
                        'settings.view' => 'Réglages — Voir',
                        'settings.create' => 'Réglages — Créer',
                        'settings.update' => 'Réglages — Modifier',
                        'settings.delete' => 'Réglages — Supprimer',
                        'users.view' => 'Utilisateurs — Voir',
                        'users.create' => 'Utilisateurs — Créer',
                        'users.update' => 'Utilisateurs — Modifier',
                        'users.delete' => 'Utilisateurs — Supprimer',
                    ])
                    ->columns(2),
                Toggle::make('is_active')
                    ->label('Compte actif')
                    ->default(true),
                Toggle::make('must_change_password')
                    ->label('Doit changer son mot de passe')
                    ->default(true),
            ]);
    }
}
