<?php

namespace App\Filament\Resources\Workouts\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use App\Models\Exercises;

class WorkoutForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Header')
                    ->schema([
                        Select::make('day')
                            ->label('Day')
                            ->options([
                                'Push' => 'Push',
                                'Pull' => 'Pull',
                                'Legs' => 'Legs',
                                'Upper' => 'Upper',
                                'Lower' => 'Lower',
                                'Full Body' => 'Full Body',
                                'Cardio' => 'Cardio',
                                'Other' => 'Other',
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set) {
                                if (!$state) {
                                    $set('loaded_from', null);
                                    return;
                                }

                                $lastWorkout = \App\Models\Workout::where('day', $state)
                                    ->latest('created_at')
                                    ->with([
                                        'details' => function ($query) {
                                            $query->orderBy('seq');
                                        }
                                    ])
                                    ->first();

                                if ($lastWorkout) {
                                    $prefilledDetails = $lastWorkout->details->map(function ($detail) {
                                        return [
                                            'exercise_id' => $detail->exercise_id,
                                            'categories' => $detail->categories,
                                            'sets' => $detail->sets,
                                            'reps' => $detail->reps,
                                            'weight' => $detail->weight,
                                            // 'seq' key removed to allow fresh reordering
                                        ];
                                    })->toArray();

                                    $set('details', $prefilledDetails);
                                    $set('loaded_from', 'Last record: ' . $lastWorkout->created_at->format('d M Y H:i'));
                                } else {
                                    $set('loaded_from', null);
                                }
                            }),
                        DatePicker::make('date')
                            ->label('Date')
                            ->default(now())
                            ->required(),
                        TimePicker::make('start_time')
                            ->label('Start Time')
                            ->default(now())
                            ->seconds(false),
                        TimePicker::make('end_time')
                            ->label('End Time')
                            ->seconds(false),
                        Textarea::make('notes')
                            ->label('Notes')
                            ->columnSpanFull(),
                    ])->columns(2)
                    ->columnSpanFull(),

                Hidden::make('loaded_from'),

                Repeater::make('details')
                    ->relationship()
                    ->label(fn(Get $get) => $get('loaded_from') ? 'Details (' . $get('loaded_from') . ')' : 'Details')
                    ->orderColumn('seq')
                    ->reorderableWithButtons(true)
                    ->schema([
                        Select::make('exercise_id')
                            ->label('Exercise')
                            ->options(function (Get $get) {
                                $day = $get('../../day');
                                $repeaterItems = $get('../../details') ?? [];
                                $selectedExerciseIds = collect($repeaterItems)->pluck('exercise_id')->filter();
                                $currentValue = $get('exercise_id');

                                $idsToExclude = $selectedExerciseIds->reject(fn($id) => $id == $currentValue)->toArray();

                                return Exercises::query()
                                    ->when($day, fn($query) => $query->where('day', 'like', "%{$day}%"))
                                    ->whereNotIn('id', $idsToExclude)
                                    ->pluck('name', 'id');
                            })
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(
                                fn($state, Set $set) =>
                                $set('categories', Exercises::find($state)?->categories ?? '')
                            ),
                        \Filament\Forms\Components\TextInput::make('categories')
                            ->label('Category')
                            // ->disabled()
                            ->readOnly(),
                        TextInput::make('sets')
                            ->label('Sets')
                            ->numeric()
                            ->required(),
                        TextInput::make('reps')
                            ->label('Reps')
                            ->numeric()
                            ->required(),
                        TextInput::make('weight')
                            ->label('Weight')
                            ->suffix('kg')
                            ->numeric()
                            ->required(),
                    ])
                    ->columns(5)
                    ->columnSpanFull(),
            ]);
    }
}
