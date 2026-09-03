<?php

namespace App\Filament\Resources\Enrollments\Tables;

use App\EnrollmentStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EnrollmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->label('Reference')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Peserta')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('courseSession.trainingCourse.title')
                    ->label('Kursus')
                    ->searchable(),
                TextColumn::make('courseSession.starts_at')
                    ->label('Sesi')
                    ->dateTime('d M Y, g:i A')
                    ->sortable(),
                TextColumn::make('pax')
                    ->label('Pax')
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->label('Jumlah')
                    ->money('MYR')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof EnrollmentStatus ? $state->label() : (string) $state)
                    ->color(fn ($state): string => $state instanceof EnrollmentStatus && $state === EnrollmentStatus::Paid ? 'success' : 'warning'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
