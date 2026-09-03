<?php

namespace App\Filament\Resources\CourseSessions\Tables;

use App\SessionMode;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CourseSessionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('trainingCourse.title')
                    ->label('Kursus')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('mode')
                    ->label('Format')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof SessionMode ? $state->label() : (string) $state),
                TextColumn::make('starts_at')
                    ->label('Mula')
                    ->dateTime('d M Y, g:i A')
                    ->sortable(),
                TextColumn::make('location')
                    ->label('Lokasi')
                    ->limit(32),
                TextColumn::make('capacity')
                    ->label('Kapasiti')
                    ->sortable(),
                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Aktif' : 'Tidak aktif')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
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
