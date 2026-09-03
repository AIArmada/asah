<?php

namespace App\Filament\Resources\TrainingCourses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TrainingCourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Maklumat kursus')
                    ->schema([
                        TextInput::make('title')
                            ->label('Tajuk')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('category')
                            ->label('Kategori')
                            ->maxLength(255),
                        Select::make('level')
                            ->label('Tahap')
                            ->options([
                                'beginner' => 'Beginner friendly',
                                'intermediate' => 'Intermediate',
                            ])
                            ->required(),
                        Textarea::make('short_description')
                            ->label('Ringkasan')
                            ->required()
                            ->maxLength(500)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Penerangan penuh')
                            ->required()
                            ->rows(8)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Harga & penerbitan')
                    ->schema([
                        TextInput::make('duration_hours')
                            ->label('Tempoh (jam)')
                            ->numeric()
                            ->step(0.5)
                            ->minValue(0.5)
                            ->required(),
                        TextInput::make('price_per_pax')
                            ->label('Harga per pax')
                            ->numeric()
                            ->prefix('RM')
                            ->minValue(0)
                            ->required(),
                        TextInput::make('hero_image_url')
                            ->label('URL gambar utama')
                            ->url()
                            ->maxLength(2048)
                            ->columnSpanFull(),
                        Toggle::make('is_featured')
                            ->label('Paparkan sebagai featured'),
                        Toggle::make('is_published')
                            ->label('Published')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
