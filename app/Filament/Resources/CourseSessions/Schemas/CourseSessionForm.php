<?php

namespace App\Filament\Resources\CourseSessions\Schemas;

use App\SessionMode;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CourseSessionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('training_course_id')
                    ->label('Kursus')
                    ->relationship('trainingCourse', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('mode')
                    ->label('Format')
                    ->options(collect(SessionMode::cases())->mapWithKeys(fn (SessionMode $mode): array => [$mode->value => $mode->label()]))
                    ->required(),
                DateTimePicker::make('starts_at')
                    ->label('Mula')
                    ->seconds(false)
                    ->required(),
                DateTimePicker::make('ends_at')
                    ->label('Tamat')
                    ->seconds(false)
                    ->after('starts_at')
                    ->required(),
                TextInput::make('location')
                    ->label('Lokasi')
                    ->placeholder('Online via Zoom / alamat venue')
                    ->maxLength(255),
                TextInput::make('meeting_url')
                    ->label('Meeting URL')
                    ->url()
                    ->maxLength(2048),
                TextInput::make('capacity')
                    ->label('Kapasiti')
                    ->numeric()
                    ->minValue(1)
                    ->required()
                    ->default(20),
                Toggle::make('is_active')
                    ->label('Sesi aktif')
                    ->default(true),
            ]);
    }
}
