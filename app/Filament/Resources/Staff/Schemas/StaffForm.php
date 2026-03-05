<?php

namespace App\Filament\Resources\Staff\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StaffForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('staff_title')
                    ->options([
                        'Mr.' => 'Mr.',
                        'Mrs.' => 'Mrs.',
                        'Ms.' => 'Ms.',
                        'Dr.' => 'Dr.',
                        'Prof.' => 'Prof.',
                    ])
                    ->label('Title')
                    ->required(),

                TextInput::make('staff_first_name')
                    ->label('First Name')
                    ->required(),
                TextInput::make('staff_initials')
                    ->label('Initials')
                    ->required(),

                TextInput::make('staff_last_name')
                    ->label('Last Name')
                    ->required(),
                Select::make('staff_position')
                    ->options([
                        'Director' => 'Director',
                        'Deputy Director' => 'Deputy Director',
                        'Research Fellow' => 'Research Fellow',
                        'Junior Research Fellow' => 'Junior Research Fellow',
                        'Systems Engineer' => 'Systems Engineer',
                        'Data Manager' => 'Data Manager',
                        'Administrative Officer' => 'Administrative Officer',
                        'Secretary' => 'Secretary',
                        'Office Executive' => 'Office Executive',
                    ])
                    ->label('Position')
                    ->required(),
                TextInput::make('staff_emp_id')
                    ->label('Employee ID'),
                TextInput::make('staff_rank')
                    ->visible(fn () => auth()->user()->hasRole('super_admin'))
                    ->label('Rank'),

                Select::make('staff_status')
                    ->options([
                        'Active' => 'Active',
                        'Retired' => 'Retired',
                        'Contract expired' => 'Contract expired',
                        'On Leave' => 'On Leave',
                        'Study Leave' => 'Study Leave',
                        'Terminated' => 'Terminated',
                        'Resigned' => 'Resigned',
                    ])
                    ->label('Status')
                    ->required(),

                TextInput::make('staff_phone')
                    ->tel()
                    ->label('Phone Number')
                    ->required(),
                TextInput::make('staff_email')
                    ->email()
                    ->required()
                    ->label('Email Address'),
                TextInput::make('staff_qualifications')
                    ->required(),
                FileUpload::make('staff_photo')
                    ->label('Photo')
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatioOptions([
                        null,
                        '16:9',
                        '4:3',
                        '1:1',
                    ])
                    ->directory('staff-photos')
                    ->maxSize(1024)
                    ->acceptedFileTypes(['image/*']),

                // RichEditor::make('staff_profile')
                //     ->toolbarButtons([
                //     ['clearFormatting', 'bold', 'italic', 'underline', 'strike', 'subscript', 'superscript', 'link'],
                //     ['h2', 'h3', 'textColor',  'highlight',  'alignStart', 'alignCenter', 'alignEnd'],
                //     ['blockquote', 'codeBlock', 'bulletList', 'orderedList'],
                //     ['table', 'attachFiles'],
                //     ['undo', 'redo'],
                // ])
                //     ->columnSpanFull(),
                // TextInput::make('staff_cv'),
                // TextInput::make('staff_has_attachments'),

                // TextInput::make('staff_reg_complete'),
                // TextInput::make('user_id')
                //     ->numeric(),
                // TextInput::make('created_by')
                //     ->numeric(),
                // TextInput::make('updated_by')
                //     ->numeric(),
            ]);
    }
}
