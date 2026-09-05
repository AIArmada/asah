<?php

namespace App\Filament\Resources\TrainingCourses\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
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
                Section::make('AI training course')
                    ->schema([
                        TextInput::make('title')
                            ->label('Title')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        TextInput::make('category')
                            ->label('AI topic')
                            ->maxLength(255),
                        Select::make('level')
                            ->label('Level')
                            ->options([
                                'beginner' => 'Beginner friendly',
                                'intermediate' => 'Intermediate',
                            ])
                            ->required(),
                        Textarea::make('short_description')
                            ->label('Short description')
                            ->required()
                            ->maxLength(500)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Full description')
                            ->required()
                            ->rows(8)
                            ->columnSpanFull(),
                        Repeater::make('modules')
                            ->label('Course modules')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Module title')
                                    ->required(),
                                Textarea::make('description')
                                    ->label('Module description')
                                    ->required()
                                    ->rows(3),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                            ->addActionLabel('Add module')
                            ->collapsible()
                            ->defaultItems(0)
                            ->columnSpanFull(),
                        Repeater::make('outcomes')
                            ->label('Participant outcomes')
                            ->simple(TextInput::make('outcome')->required())
                            ->addActionLabel('Add outcome')
                            ->defaultItems(0)
                            ->columnSpanFull(),
                        Repeater::make('gallery')
                            ->label('Course visual playbook')
                            ->schema([
                                TextInput::make('path')
                                    ->label('Local image path or URL')
                                    ->required()
                                    ->maxLength(2048),
                                TextInput::make('alt')
                                    ->label('Alt text')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('caption')
                                    ->label('Caption')
                                    ->maxLength(500),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['caption'] ?? $state['alt'] ?? null)
                            ->addActionLabel('Add visual')
                            ->collapsible()
                            ->defaultItems(0)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Delivery & publishing')
                    ->schema([
                        TextInput::make('duration_hours')
                            ->label('Duration (hours)')
                            ->numeric()
                            ->step(0.5)
                            ->minValue(0.5)
                            ->required(),
                        TextInput::make('price_per_pax')
                            ->label('Price per person')
                            ->numeric()
                            ->prefix('RM')
                            ->minValue(0)
                            ->placeholder('To be announced')
                            ->helperText('Leave blank while the public price is being confirmed.'),
                        TextInput::make('hero_image_url')
                            ->label('AI training hero image path or URL')
                            ->maxLength(2048)
                            ->columnSpanFull(),
                        Toggle::make('is_featured')
                            ->label('Show as featured AI training'),
                        Toggle::make('is_published')
                            ->label('Published')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
    }
}
