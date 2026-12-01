<?php

namespace App\Filament\Resources\Announcements\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Titre')
                    ->required(),
                MarkdownEditor::make('body')
                    ->label('Texte')
                    ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList'])
                    ->required()
                    ->columnSpanFull(),
                DateTimePicker::make('published_at')
                    ->label('Date de publication')
                    ->native(false)
                    ->seconds(false)
                    ->displayFormat('d/m/Y H:i'),
                Toggle::make('is_published')
                    ->label('Publiée')
                    ->onColor('success')
                    ->offColor('gray')
                    ->required(),
            ]);
    }
}
