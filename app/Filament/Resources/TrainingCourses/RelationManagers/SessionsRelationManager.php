<?php

namespace App\Filament\Resources\TrainingCourses\RelationManagers;

use App\Filament\Resources\CourseSessions\Schemas\CourseSessionForm;
use App\SessionMode;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SessionsRelationManager extends RelationManager
{
    protected static bool $shouldSkipAuthorization = true;

    protected static string $relationship = 'sessions';

    protected static ?string $title = 'Upcoming AI sessions';

    protected static ?string $modelLabel = 'AI training session';

    protected static ?string $pluralModelLabel = 'AI training sessions';

    protected static string|\BackedEnum|null $icon = Heroicon::OutlinedCalendarDays;

    public function form(Schema $schema): Schema
    {
        return CourseSessionForm::configure($schema, includeCourse: false);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('starts_at')
            ->columns([
                TextColumn::make('starts_at')
                    ->label('Date & start time')
                    ->dateTime('d M Y, g:i A')
                    ->sortable(),
                TextColumn::make('mode')
                    ->label('Format')
                    ->badge()
                    ->formatStateUsing(fn ($state): string => $state instanceof SessionMode ? $state->label() : (string) $state),
                TextColumn::make('location')
                    ->label('Location / platform')
                    ->placeholder('—')
                    ->limit(32),
                TextColumn::make('remaining_slots')
                    ->label('Spots left')
                    ->numeric()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),
            ])
            ->defaultSort('starts_at')
                    ->emptyStateHeading('No upcoming AI sessions yet')
                    ->emptyStateDescription('Add the first date and delivery format for this AI course.')
            ->headerActions([
                CreateAction::make()
                    ->label('Add AI session'),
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
