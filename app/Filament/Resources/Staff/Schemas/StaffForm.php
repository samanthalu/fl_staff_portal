<?php

namespace App\Filament\Resources\Staff\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class StaffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('staff_title')
                    ->required(),
                TextInput::make('staff_first_name')
                    ->required(),
                TextInput::make('staff_initials'),
                TextInput::make('staff_last_name')
                    ->required(),
                TextInput::make('staff_position')
                    ->required(),
                TextInput::make('staff_emp_id'),
                TextInput::make('staff_rank'),
                TextInput::make('staff_status'),
                TextInput::make('staff_phone')
                    ->tel()
                    ->required(),
                TextInput::make('staff_email')
                    ->email()
                    ->required(),
                TextInput::make('staff_photo'),
                Textarea::make('staff_profile')
                    ->columnSpanFull(),
                TextInput::make('staff_cv'),
                TextInput::make('staff_has_attachments'),
                TextInput::make('staff_qualifications')
                    ->required(),
                TextInput::make('staff_reg_complete'),
                TextInput::make('user_id')
                    ->numeric(),
                TextInput::make('created_by')
                    ->numeric(),
                TextInput::make('updated_by')
                    ->numeric(),
            ]);
    }
}
