<?php

namespace App\Filament\Resources\GalleryItems\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class GalleryItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Tajuk')
                    ->required()
                    ->maxLength(255),
                TextInput::make('image_url')
                    ->label('URL gambar')
                    ->url()
                    ->required()
                    ->maxLength(2048),
                DatePicker::make('event_date')
                    ->label('Tarikh event'),
                TextInput::make('sort_order')
                    ->label('Susunan')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
                Textarea::make('caption')
                    ->label('Caption')
                    ->rows(4)
                    ->columnSpanFull(),
                Toggle::make('is_featured')
                    ->label('Featured')
                    ->default(true),
                Toggle::make('is_published')
                    ->label('Published')
                    ->default(true),
            ]);
    }
}
