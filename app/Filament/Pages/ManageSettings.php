<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use App\Services\SiteSettings;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Réglages du site';

    protected static ?string $title = 'Réglages du site';

    protected string $view = 'filament.pages.manage-settings';

    public array $data = [];

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->can('settings.view');
    }

    public function mount(): void
    {
        $settings = app(SiteSettings::class)->all();

        $paragraphs = $settings['content']['about']['paragraphs'] ?? [];
        $settings['content']['about']['paragraphs'] = array_map(
            fn (string $paragraph): array => ['text' => $paragraph],
            $paragraphs,
        );

        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations de l’église')
                    ->description('Nom, coordonnées et informations principales.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')->label('Nom complet')->required()->maxLength(255),
                        TextInput::make('short_name')->label('Nom court')->required()->maxLength(255),
                        TextInput::make('tagline')->label('Slogan')->required()->maxLength(255),
                        TextInput::make('address')->label('Adresse')->required()->maxLength(255),
                        TextInput::make('city')->label('Ville')->required()->maxLength(255),
                        TextInput::make('phone')->label('Téléphone')->tel()->required()->maxLength(50),
                        TextInput::make('email')->label('E-mail')->email()->required()->maxLength(255),
                    ]),
                Section::make('Horaires')
                    ->description('Ajoutez ou modifiez les rencontres régulières.')
                    ->schema([
                        Repeater::make('schedules')
                            ->label('Horaires')
                            ->addActionLabel('Ajouter un horaire')
                            ->columns(3)
                            ->schema([
                                TextInput::make('label')->label('Intitulé')->required(),
                                TextInput::make('day')->label('Jour')->required(),
                                TextInput::make('time')->label('Heure')->required(),
                            ])
                            ->default([]),
                    ]),
                Section::make('Textes')
                    ->description('Textes de l’accueil et de la page À propos.')
                    ->columns(1)
                    ->schema([
                        TextInput::make('content.home.hero_title')->label('Titre d’accueil')->required(),
                        MarkdownEditor::make('content.home.introduction.description')
                            ->label('Présentation d’accueil')
                            ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList']),
                        MarkdownEditor::make('content.about.description')
                            ->label('Description de la page À propos')
                            ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList']),
                        Repeater::make('content.about.paragraphs')
                            ->label('Paragraphes À propos')
                            ->addActionLabel('Ajouter un paragraphe')
                            ->schema([
                                MarkdownEditor::make('text')
                                    ->label('Texte')
                                    ->toolbarButtons(['bold', 'italic', 'link', 'bulletList', 'orderedList'])
                                    ->required(),
                            ])
                            ->default([]),
                    ]),
                Section::make('Réseaux et liens')
                    ->columns(2)
                    ->schema([
                        TextInput::make('socials.facebook')->label('Facebook')->url()->nullable(),
                        TextInput::make('socials.youtube')->label('YouTube')->url()->nullable(),
                        TextInput::make('donation_url')->label('Lien de don')->url()->required(),
                        TextInput::make('map_url')->label('Lien vers le plan')->url()->nullable(),
                    ]),
                Section::make('Identité visuelle')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('logo_path')
                            ->label('Logo')
                            ->disk('uploads')
                            ->directory('branding')
                            ->visibility('public')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120),
                        FileUpload::make('favicon_path')
                            ->label('Favicon')
                            ->disk('uploads')
                            ->directory('branding')
                            ->visibility('public')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(5120),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        abort_unless(auth()->user()->can('settings.update'), 403);

        $data = $this->form->getState();

        if (isset($data['content']['about']['paragraphs']) && is_array($data['content']['about']['paragraphs'])) {
            $data['content']['about']['paragraphs'] = array_values(array_filter(
                array_map(
                    fn (array $paragraph): string => trim((string) ($paragraph['text'] ?? '')),
                    $data['content']['about']['paragraphs'],
                ),
                fn (string $paragraph): bool => $paragraph !== '',
            ));
        }

        foreach ([
            'name',
            'short_name',
            'tagline',
            'address',
            'city',
            'phone',
            'email',
            'schedules',
            'socials',
            'donation_url',
            'map_url',
            'logo_path',
            'favicon_path',
            'content',
        ] as $key) {
            Setting::updateOrCreate(
                ['setting_key' => $key],
                ['value' => $data[$key] ?? null],
            );
        }

        Notification::make()
            ->title('Réglages enregistrés')
            ->success()
            ->send();
    }
}
