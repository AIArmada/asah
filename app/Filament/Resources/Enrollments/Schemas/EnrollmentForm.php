<?php

namespace App\Filament\Resources\Enrollments\Schemas;

use App\EnrollmentStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EnrollmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('course_session_id')
                    ->label('Sesi')
                    ->relationship('courseSession', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record): string => $record->trainingCourse->title.' · '.$record->starts_at->format('d M Y, g:i A'))
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('reference')
                    ->label('Reference')
                    ->disabled()
                    ->dehydrated(),
                TextInput::make('name')
                    ->label('Nama')
                    ->required()
                    ->maxLength(120),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(120),
                TextInput::make('phone')
                    ->label('Telefon')
                    ->required()
                    ->maxLength(30),
                TextInput::make('company')
                    ->label('Organisasi')
                    ->maxLength(120),
                TextInput::make('pax')
                    ->label('Pax')
                    ->numeric()
                    ->minValue(1)
                    ->required(),
                TextInput::make('unit_price')
                    ->label('Harga unit')
                    ->numeric()
                    ->prefix('RM')
                    ->required(),
                TextInput::make('total_amount')
                    ->label('Jumlah')
                    ->numeric()
                    ->prefix('RM')
                    ->required(),
                Select::make('status')
                    ->label('Status')
                    ->options(collect(EnrollmentStatus::cases())->mapWithKeys(fn (EnrollmentStatus $status): array => [$status->value => $status->label()]))
                    ->required(),
                Select::make('payment_status')
                    ->label('Status bayaran')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                    ])
                    ->required(),
                TextInput::make('payment_method')
                    ->label('Kaedah bayaran')
                    ->maxLength(50),
                TextInput::make('payment_reference')
                    ->label('Payment reference')
                    ->maxLength(120),
                Textarea::make('notes')
                    ->label('Nota')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }
}
