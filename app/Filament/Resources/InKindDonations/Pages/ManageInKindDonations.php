<?php

namespace App\Filament\Resources\InKindDonations\Pages;

use App\Filament\Resources\InKindDonations\InKindDonationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageInKindDonations extends ManageRecords
{
    protected static string $resource = InKindDonationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
