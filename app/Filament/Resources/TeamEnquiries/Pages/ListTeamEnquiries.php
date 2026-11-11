<?php

namespace App\Filament\Resources\TeamEnquiries\Pages;

use App\Filament\Resources\TeamEnquiries\TeamEnquiryResource;
use Filament\Resources\Pages\ListRecords;

class ListTeamEnquiries extends ListRecords
{
    protected static string $resource = TeamEnquiryResource::class;
}
