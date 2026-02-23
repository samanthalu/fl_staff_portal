<?php

namespace App\Filament\Resources\StaffProfiles\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StaffProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('staff_id')
                    ->numeric(),
                Textarea::make('profile_summary')
                    ->columnSpanFull(),
                Textarea::make('research_interests')
                    ->columnSpanFull(),
                Textarea::make('publications')
                    ->columnSpanFull(),
                Textarea::make('awards')
                    ->columnSpanFull(),
                Textarea::make('professional_memberships')
                    ->columnSpanFull(),
            ]);
    }
}
