<?php

declare(strict_types=1);

namespace App\Filament\Resources\TrainingEvents\Schemas;

use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TrainingEventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Past AI training')
                    ->schema([
                        TextInput::make('title')
                            ->label('Event title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('organization')
                            ->label('Organization')
                            ->maxLength(255),
                        DatePicker::make('event_date')
                            ->label('Event date'),
                        TextInput::make('event_period')
                            ->label('Period / event month')
                            ->placeholder('October 2026')
                            ->maxLength(255),
                        TextInput::make('venue')
                            ->label('Location / venue')
                            ->maxLength(255),
                        TextInput::make('format')
                            ->label('Training format')
                            ->placeholder('In person / Online / Hybrid')
                            ->maxLength(255),
                        TextInput::make('audience')
                            ->label('Participants / audience')
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Textarea::make('summary')
                            ->label('Summary')
                            ->rows(3)
                            ->columnSpanFull(),
                        Textarea::make('story')
                            ->label('Story / description')
                            ->rows(7)
                            ->columnSpanFull(),
                        TagsInput::make('outcomes')
                            ->label('AI training outcomes')
                            ->placeholder('Add an outcome and press Enter')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Testimonial')
                    ->description('Fill this in only after the quote and publishing permission are confirmed.')
                    ->schema([
                        Textarea::make('testimonial_quote')
                            ->label('Quote')
                            ->rows(4)
                            ->columnSpanFull(),
                        TextInput::make('testimonial_name')
                            ->label('Name')
                            ->maxLength(255),
                        TextInput::make('testimonial_role')
                            ->label('Role')
                            ->maxLength(255),
                        TextInput::make('testimonial_organization')
                            ->label('Organization')
                            ->maxLength(255),
                        DateTimePicker::make('testimonial_consent_at')
                            ->label('Permission confirmed at')
                            ->seconds(false)
                            ->required(fn ($get): bool => filled($get('testimonial_quote')))
                            ->helperText('Required before a testimonial is shown publicly.'),
                    ])
                    ->columns(2),
                Section::make('Publishing')
                    ->schema([
                        TextInput::make('source_folder_url')
                            ->label('Source / reference')
                            ->url()
                            ->rules([
                                function (string $attribute, mixed $value, Closure $fail): void {
                                    if ($value === null || $value === '') {
                                        return;
                                    }

                                    if (! is_string($value) || filter_var($value, FILTER_VALIDATE_URL) === false || parse_url($value, PHP_URL_SCHEME) !== 'https') {
                                        $fail('Use a valid HTTPS source URL.');
                                    }
                                },
                            ])
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Sort order')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        Toggle::make('is_featured')
                            ->label('Featured'),
                        Toggle::make('is_published')
                            ->label('Publish to public')
                            ->default(false),
                    ])
                    ->columns(2),
            ]);
    }
}
