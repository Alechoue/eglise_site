<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Titre')
                    ->required(),
                MarkdownEditor::make('description')
                    ->label('Description')
                    ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList'])
                    ->columnSpanFull(),
                DateTimePicker::make('starts_at')
                    ->label('Date et heure')
                    ->native(false)
                    ->seconds(false)
                    ->displayFormat('d/m/Y H:i')
                    ->timeZone('Africa/Porto-Novo')
                    ->required(),
                TextInput::make('location')
                    ->label('Lieu'),
                Toggle::make('is_published')
                    ->label('Publié')
                    ->onColor('success')
                    ->offColor('gray')
                    ->required(),
            ]);
    }
}
