<?php

namespace App\Filament\Resources\EmployeeMoodles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EmployeeMoodlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),
                TextColumn::make('username')
                    ->searchable(),
                TextColumn::make('emp_number')
                    ->searchable(),
                TextColumn::make('emp_id')
                    ->searchable(),
                TextColumn::make('personal_email')
                    ->searchable(),
                TextColumn::make('corporate_email')
                    ->searchable(),
                TextColumn::make('city')
                    ->searchable(),
                TextColumn::make('timezone')
                    ->searchable(),
                TextColumn::make('emp_position')
                    ->searchable(),
                TextColumn::make('sex')
                    ->searchable(),
                TextColumn::make('first_name')
                    ->searchable(),
                TextColumn::make('middle_name')
                    ->searchable(),
                TextColumn::make('last_name')
                    ->searchable(),
                TextColumn::make('fullname')
                    ->searchable(),
                TextColumn::make('worklocation')
                    ->searchable(),
                IconColumn::make('emp_active_status')
                    ->boolean(),
                TextColumn::make('emp_status')
                    ->searchable(),
                TextColumn::make('area_outlet')
                    ->searchable(),
                TextColumn::make('regional_manager_name')
                    ->searchable(),
                TextColumn::make('moodle_student_id')
                    ->searchable(),
                TextColumn::make('last_moodle_sync')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
