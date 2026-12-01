<?php

namespace App\Filament\Resources\Albums\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AlbumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Titre')
                    ->required(),
                TextInput::make('slug')
                    ->label('Identifiant dans l’adresse')
                    ->helperText('Utilisé dans l’adresse de l’album.')
                    ->required(),
                Textarea::make('description')
                    ->label('Description')
                    ->columnSpanFull(),
                DatePicker::make('taken_at')
                    ->label('Date des photos')
                    ->native(false)
                    ->displayFormat('d/m/Y'),
            ]);
    }
}
