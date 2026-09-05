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
    public static function configure(Schema $schema, bool $includeCourse = true): Schema
    {
        $components = [
            Select::make('mode')
                ->label('AI delivery format')
                ->options(collect(SessionMode::cases())->mapWithKeys(fn (SessionMode $mode): array => [$mode->value => $mode->label()]))
                ->required(),
            DateTimePicker::make('starts_at')
                ->label('Starts at')
                ->seconds(false)
                ->required(),
            DateTimePicker::make('ends_at')
                ->label('Ends at')
                ->seconds(false)
                ->after('starts_at')
                ->required(),
            TextInput::make('location')
                ->label('Location')
                ->placeholder('Online via Zoom / venue address')
                ->maxLength(255),
            TextInput::make('meeting_url')
                ->label('Online meeting URL')
                ->url()
                ->maxLength(2048),
            TextInput::make('capacity')
                ->label('Places available')
                ->numeric()
                ->minValue(1)
                ->required()
                ->default(20),
            Toggle::make('is_active')
                ->label('Active session')
                ->default(true),
        ];

        if ($includeCourse) {
            array_unshift(
                $components,
                Select::make('training_course_id')
                    ->label('AI course')
                    ->relationship('trainingCourse', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
            );
        }

        return $schema
            ->components($components);
    }
}
