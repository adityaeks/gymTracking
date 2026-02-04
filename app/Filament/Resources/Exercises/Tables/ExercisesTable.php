<?php

namespace App\Filament\Resources\Exercises\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class ExercisesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('categories')
                    ->searchable(),
                TextColumn::make('day')
                    ->searchable(),
                TextColumn::make('description')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('categories')
                    ->options([
                        'Chest' => 'Chest',
                        'Back' => 'Back',
                        'Legs' => 'Legs',
                        'Shoulders' => 'Shoulders',
                        'Arms' => 'Arms',
                        'Core' => 'Core',
                        'Cardio' => 'Cardio',
                    ])
                    ->searchable(),
                TextColumn::make('day')
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('categories')
                    ->options([
                        'Chest' => 'Chest',
                        'Back' => 'Back',
                        'Legs' => 'Legs',
                        'Shoulders' => 'Shoulders',
                        'Arms' => 'Arms',
                        'Core' => 'Core',
                        'Cardio' => 'Cardio',
                    ])
                    ->searchable(),
                SelectFilter::make('day')
                    ->options([
                        'Push' => 'Push',
                        'Pull' => 'Pull',
                        'Legs' => 'Legs',
                        'Cardio' => 'Cardio',
                        'Full Body' => 'Full Body',
                        'Upper Body' => 'Upper Body',
                        'Lower Body' => 'Lower Body',
                    ])
                    ->searchable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
            ]);
    }
}
