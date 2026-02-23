<?php

namespace App\Filament\Resources\StaffProfiles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StaffProfileInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('staff_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('profile_summary')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('research_interests')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('publications')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('awards')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('professional_memberships')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
