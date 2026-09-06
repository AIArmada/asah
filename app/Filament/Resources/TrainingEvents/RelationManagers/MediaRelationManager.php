<?php

declare(strict_types=1);

namespace App\Filament\Resources\TrainingEvents\RelationManagers;

use App\Support\ExternalVideoUrl;
use Closure;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MediaRelationManager extends RelationManager
{
    protected static string $relationship = 'media';

    protected static ?string $title = 'AI training photos & videos';

    protected static ?string $modelLabel = 'media';

    protected static ?string $pluralModelLabel = 'media';

    protected static string|\BackedEnum|null $icon = Heroicon::OutlinedPhoto;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('media_type')
                    ->label('Media type')
                    ->options([
                        'image' => 'Image',
                        'video' => 'Video',
                    ])
                    ->live()
                    ->required(),
                FileUpload::make('storage_path')
                    ->label('Local file')
                    ->disk('local')
                    ->directory('events')
                    ->visibility('private')
                    ->acceptedFileTypes([
                        'image/gif',
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                        'video/mp4',
                        'video/quicktime',
                        'video/webm',
                    ])
                    ->maxSize(51200)
                    ->helperText('Files are stored locally, not as a Drive link.'),
                TextInput::make('external_url')
                    ->label('Video URL')
                    ->url()
                    ->rules([
                        function (string $attribute, mixed $value, Closure $fail): void {
                            if ($value !== null && $value !== '' && (! is_string($value) || ! ExternalVideoUrl::isAllowed($value))) {
                                $fail('Use an HTTPS YouTube or Vimeo URL.');
                            }
                        },
                    ])
                    ->visible(fn ($get): bool => $get('media_type') === 'video')
                    ->helperText('For example: YouTube, Vimeo or your preferred video platform.'),
                TextInput::make('original_name')
                    ->label('Original filename')
                    ->maxLength(255),
                Textarea::make('caption')
                    ->label('Caption')
                    ->rows(3)
                    ->columnSpanFull(),
                Textarea::make('alt_text')
                    ->label('Alt text')
                    ->rows(2)
                    ->columnSpanFull(),
                TextInput::make('source_url')
                    ->label('Source URL')
                    ->url()
                    ->rules([
                        function (string $attribute, mixed $value, Closure $fail): void {
                            if ($value === null || $value === '') {
                                return;
                            }

                            if (! is_string($value) || filter_var($value, FILTER_VALIDATE_URL) === false || parse_url($value, PHP_URL_SCHEME) !== 'https') {
                                $fail('Use a valid HTTPS source URL.');
                            }
                        },
                    ])
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->label('Sort order')
                    ->numeric()
                    ->minValue(0)
                    ->default(0)
                    ->required(),
                Toggle::make('is_featured')
                    ->label('Use as hero / featured'),
                Toggle::make('is_published')
                    ->label('Publish media')
                    ->default(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('media_type')
                    ->label('Media type')
                    ->badge(),
                TextColumn::make('original_name')
                    ->label('File')
                    ->searchable(),
                TextColumn::make('caption')
                    ->label('Caption')
                    ->limit(40)
                    ->placeholder('—'),
                IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),
                IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->headerActions([
                CreateAction::make()->label('Add media'),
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
