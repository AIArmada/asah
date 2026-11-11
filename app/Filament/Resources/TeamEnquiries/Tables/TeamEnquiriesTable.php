<?php

namespace App\Filament\Resources\TeamEnquiries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TeamEnquiriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Contact')
                    ->description(fn ($record): string => $record->email)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('organisation')
                    ->label('Organisation')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('team_size')
                    ->label('Team size')
                    ->toggleable(),
                TextColumn::make('work_challenge')
                    ->label('Work challenge')
                    ->limit(70)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('preferred_format')
                    ->label('Format')
                    ->badge()
                    ->toggleable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning',
                        'contacted' => 'info',
                        'qualified' => 'success',
                        default => 'gray',
                    })
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime('d M Y, g:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'new' => 'New',
                        'contacted' => 'Contacted',
                        'qualified' => 'Qualified',
                        'closed' => 'Closed',
                    ]),
                SelectFilter::make('preferred_format')
                    ->label('Format')
                    ->options([
                        'online' => 'Online',
                        'in_person' => 'In person',
                        'either' => 'Either',
                    ]),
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
