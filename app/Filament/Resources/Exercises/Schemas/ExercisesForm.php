<?php

namespace App\Filament\Resources\Exercises\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class ExercisesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('categories')
                    ->options([
                        'Chest' => 'Chest',
                        'Back' => 'Back',
                        'Legs' => 'Legs',
                        'Shoulders' => 'Shoulders',
                        'Biceps' => 'Biceps',
                        'Triceps' => 'Triceps',
                        'Arms' => 'Arms',
                        'Core' => 'Core',
                        'Cardio' => 'Cardio',
                    ])
                    ->searchable()
                    ->required(),
                Select::make('day')
                    ->options([
                        'Push' => 'Push',
                        'Pull' => 'Pull',
                        'Legs' => 'Legs',
                        'Cardio' => 'Cardio',
                        'Full Body' => 'Full Body',
                        'Upper Body' => 'Upper Body',
                        'Lower Body' => 'Lower Body',
                    ])
                    ->searchable()
                    ->required(),
                Textarea::make('description')
                    ->rows(3),
            ]);
    }
}
