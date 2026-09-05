<?php

namespace App\Filament\Resources\TrainingEvents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TrainingEventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('AI training event')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('organization')
                    ->label('Organization')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('event_date')
                    ->label('Date')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('event_period')
                    ->label('Period')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('media_count')
                    ->label('Photos / videos')
                    ->counts('media'),
                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),
                IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),
            ])
            ->defaultSort('event_date', 'desc')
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
