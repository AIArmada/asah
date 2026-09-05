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
                    ->label('AI course')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('mode')
                    ->label('Format')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof SessionMode ? $state->label() : (string) $state),
                TextColumn::make('starts_at')
                    ->label('Starts at')
                    ->dateTime('d M Y, g:i A')
                    ->sortable(),
                TextColumn::make('location')
                    ->label('Location')
                    ->limit(32),
                TextColumn::make('capacity')
                    ->label('Capacity')
                    ->sortable(),
                TextColumn::make('is_active')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Active' : 'Inactive')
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
