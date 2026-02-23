<?php

namespace App\Filament\Resources\Staff\Tables;

use Dom\Text;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StaffTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // TextColumn::make('user.email')
                //     ->searchable(),
                // TextColumn::make('staff_first_name')
                //     ->searchable(),
                // TextColumn::make('staff_initials')
                //     ->searchable(),
                // TextColumn::make('staff_last_name')
                    // ->searchable(),

                TextColumn::make('name')
                    ->state(fn ($record) => $record->staff_title . ' ' . $record->staff_first_name . ' ' . $record->staff_initials . ' ' . $record->staff_last_name  )
                    ->weight('bold')
                    ->searchable(query: function ($query, string $search) {
                    $query->where('staff_first_name', 'like', "%{$search}%")
                        ->orWhere('staff_last_name', 'like', "%{$search}%")
                        ->orWhere('staff_title', 'like', "%{$search}%");
                    }),

                TextColumn::make('staff_position')
                    ->searchable(),

                TextColumn::make('staff_phone')
                    ->searchable(),
                TextColumn::make('staff_email')
                    ->searchable(),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
