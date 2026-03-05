<?php

namespace App\Filament\Resources\Staff\Pages;

use App\Filament\Resources\Staff\StaffResource;
use Filament\Resources\Pages\CreateRecord;

class StaffOnboarding extends CreateRecord
{
    protected static string $resource = StaffResource::class;

    public function mutateFormDataBeforeCreate(array $data): array
    {
        // set $[data['user_id'] to current user id
        $data['user_id'] = auth()->id();

        return parent::mutateFormDataBeforeCreate($data);
    }
}
