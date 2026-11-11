<?php

namespace App\Filament\Resources\TeamEnquiries\Pages;

use App\Filament\Resources\TeamEnquiries\TeamEnquiryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTeamEnquiry extends EditRecord
{
    protected static string $resource = TeamEnquiryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
