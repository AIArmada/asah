<?php

namespace App\Filament\Resources\TrainingCourses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TrainingCoursesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('AI course')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category')
                    ->label('Topic')
                    ->badge()
                    ->toggleable(),
                TextColumn::make('price_per_pax')
                    ->label('Price / person')
                    ->money('MYR')
                    ->sortable(),
                TextColumn::make('sessions_count')
                    ->label('Upcoming sessions')
                    ->counts('sessions'),
                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),
                IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),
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
