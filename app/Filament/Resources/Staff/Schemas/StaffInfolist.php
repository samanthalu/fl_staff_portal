<?php

namespace App\Filament\Resources\Staff\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class StaffInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('staff_title'),
                TextEntry::make('staff_first_name'),
                TextEntry::make('staff_initials')
                    ->placeholder('-'),
                TextEntry::make('staff_last_name'),
                TextEntry::make('staff_position'),
                TextEntry::make('staff_emp_id')
                    ->placeholder('-'),
                TextEntry::make('staff_rank')
                    ->placeholder('-'),
                TextEntry::make('staff_status')
                    ->placeholder('-'),
                TextEntry::make('staff_phone'),
                TextEntry::make('staff_email'),
                TextEntry::make('staff_photo')
                    ->placeholder('-'),
                TextEntry::make('staff_profile')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('staff_cv')
                    ->placeholder('-'),
                TextEntry::make('staff_has_attachments')
                    ->placeholder('-'),
                TextEntry::make('staff_qualifications'),
                TextEntry::make('staff_reg_complete')
                    ->placeholder('-'),
                TextEntry::make('user_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('updated_by')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
