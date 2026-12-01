<?php

namespace App\Filament\Resources\Albums\RelationManagers;

use App\Services\PhotoStorage;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PhotosRelationManager extends RelationManager
{
    protected static string $relationship = 'photos';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('_upload')
                    ->label('Photo')
                    ->image()
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->maxSize(5120),
                TextInput::make('caption'),
                TextInput::make('position')
                    ->label('Position')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('caption')
            ->columns([
                ImageColumn::make('thumbnail')
                    ->label('Miniature')
                    ->getStateUsing(fn ($record): string => '/uploads/'.$record->thumbnailPath()),
                TextColumn::make('caption')
                    ->label('Légende')
                    ->searchable(),
                TextColumn::make('position')
                    ->label('Position')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Ajouter une photo')
                    ->mutateDataUsing(function (array $data): array {
                        $upload = $data['_upload'] ?? null;
                        unset($data['_upload']);

                        if (! $upload) {
                            throw new \InvalidArgumentException('Une photo est obligatoire lors de la création.');
                        }

                        $stored = app(PhotoStorage::class)->store($upload);
                        $data['path'] = $stored['path'];

                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make()
                    ->mutateDataUsing(function (array $data): array {
                        $upload = $data['_upload'] ?? null;
                        unset($data['_upload']);

                        if ($upload) {
                            $stored = app(PhotoStorage::class)->store($upload);
                            $data['path'] = $stored['path'];
                        }

                        return $data;
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
