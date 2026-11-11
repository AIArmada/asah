<?php

namespace App\Filament\Resources\TeamEnquiries\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeamEnquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Enquiry')
                    ->schema([
                        TextInput::make('name')
                            ->label('Contact name')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('email')
                            ->label('Work email')
                            ->email()
                            ->required()
                            ->maxLength(254),
                        TextInput::make('organisation')
                            ->label('Organisation')
                            ->maxLength(160),
                        Select::make('team_size')
                            ->label('Team size')
                            ->options([
                                '1-5' => '1-5 people',
                                '6-15' => '6-15 people',
                                '16-40' => '16-40 people',
                                '41-100' => '41-100 people',
                                '100+' => '100+ people',
                            ]),
                        Select::make('preferred_format')
                            ->label('Preferred format')
                            ->options([
                                'online' => 'Online',
                                'in_person' => 'In person',
                                'either' => 'Either',
                            ]),
                        TextInput::make('timing')
                            ->label('Preferred timing')
                            ->maxLength(120),
                        Textarea::make('work_challenge')
                            ->label('Work challenge')
                            ->required()
                            ->rows(6)
                            ->maxLength(2000)
                            ->columnSpanFull(),
                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'new' => 'New',
                                'contacted' => 'Contacted',
                                'qualified' => 'Qualified',
                                'closed' => 'Closed',
                            ])
                            ->default('new')
                            ->required(),
                        DateTimePicker::make('consented_at')
                            ->label('Consent recorded at'),
                        TextInput::make('source_page')
                            ->label('Source page')
                            ->maxLength(2048)
                            ->disabled(),
                    ])
                    ->columns(2),
            ]);
    }
}
