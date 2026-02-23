<?php

namespace App\Filament\Resources\Staff\RelationManagers;

use App\Filament\Resources\Staff\StaffResource;
use App\Models\StaffProfile;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;

class ProfileRelationManager extends RelationManager
{
    protected static string $relationship = 'profile';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('profile_summary')
                    ->label('Profile Summary'),

            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->headerActions([
                CreateAction::make()
                ->visible(fn ($livewire) =>
                    ! $livewire->ownerRecord->profile()->exists()
                ),
                // CreateAction::make('edit')
                //     ->label('Edit Profile'),


            ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('profile_summary')
                    ->label('Profile Summary'),
                Textarea::make('research_interests')
                    ->label('Research Interests'),
                Textarea::make('publications')
                    ->label('Publications'),
                Textarea::make('awards')
                    ->label('Awards'),
                Textarea::make('professional_memberships')
                    ->label('Professional Memberships'),
            ]);
    }
}
