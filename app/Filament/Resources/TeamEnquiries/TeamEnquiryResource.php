<?php

namespace App\Filament\Resources\TeamEnquiries;

use App\Filament\Resources\TeamEnquiries\Pages\EditTeamEnquiry;
use App\Filament\Resources\TeamEnquiries\Pages\ListTeamEnquiries;
use App\Filament\Resources\TeamEnquiries\Schemas\TeamEnquiryForm;
use App\Filament\Resources\TeamEnquiries\Tables\TeamEnquiriesTable;
use App\Models\TeamEnquiry;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TeamEnquiryResource extends Resource
{
    protected static ?string $model = TeamEnquiry::class;

    protected static ?string $navigationLabel = 'Team enquiries';

    protected static ?string $modelLabel = 'team enquiry';

    protected static ?string $pluralModelLabel = 'team enquiries';

    protected static \UnitEnum|string|null $navigationGroup = 'Team training';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    public static function form(Schema $schema): Schema
    {
        return TeamEnquiryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TeamEnquiriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTeamEnquiries::route('/'),
            'edit' => EditTeamEnquiry::route('/{record}/edit'),
        ];
    }
}
