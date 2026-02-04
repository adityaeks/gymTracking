<?php

namespace App\Filament\Resources\Workouts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Exercises;

class WorkoutsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('day')
                    ->badge()
                    ->searchable(),
                TextColumn::make('date')
                    ->date()
                    ->sortable()
                    ->searchable(),
                TextColumn::make('details_count')
                    ->counts('details')
                    ->label('Exercises'),
                TextColumn::make('duration')
                    ->label('Time')
                    ->state(function ($record) {
                        if (!$record->start_time || !$record->end_time) {
                            return '-';
                        }
                        $start = \Carbon\Carbon::parse($record->start_time);
                        $end = \Carbon\Carbon::parse($record->end_time);
                        return $start->diff($end)->format('%H:%I');
                    }),
                TextColumn::make('notes')
                    ->limit(50)
                    ->searchable(),
            ])
            ->filters([
                SelectFilter::make('day')
                    ->options([
                        'Push' => 'Push',
                        'Pull' => 'Pull',
                        'Legs' => 'Legs',
                        'Upper' => 'Upper',
                        'Lower' => 'Lower',
                        'Full Body' => 'Full Body',
                        'Cardio' => 'Cardio',
                        'Other' => 'Other',
                    ]),
                Filter::make('date')
                    ->form([
                        DatePicker::make('date')
                            ->default(now()),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date'],
                                fn(Builder $query, $date): Builder => $query->whereDate('date', $date),
                            );
                    }),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([

            ]);
    }
}
