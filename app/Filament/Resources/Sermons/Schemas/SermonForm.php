<?php

namespace App\Filament\Resources\Sermons\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class SermonForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Titre')
                    ->required(),
                DatePicker::make('preached_at')
                    ->label('Date')
                    ->native(false)
                    ->displayFormat('d/m/Y'),
                TextInput::make('video_id')
                    ->label('Lien ou identifiant YouTube')
                    ->helperText('Saisissez un identifiant YouTube ou la valeur VIDEO_ID si la vidéo n’est pas disponible.')
                    ->maxLength(255),
                Toggle::make('is_published')
                    ->label('Publié')
                    ->onColor('success')
                    ->offColor('gray')
                    ->required(),
            ]);
    }
}
