<?php

namespace App\Filament\Resources\EmployeeMoodles\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EmployeeMoodleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('username')
                    ->required()
                    ->disabled(),
                TextInput::make('emp_number')
                    ->disabled(),
                TextInput::make('emp_id')
                    ->disabled(),
                TextInput::make('init_password')
                    ->password()
                    ->required()
                    ->disabled(),
                TextInput::make('personal_email')
                    ->email()
                    ->required()
                    ->disabled(),
                TextInput::make('corporate_email')
                    ->email()
                    ->disabled(),
                TextInput::make('city')
                    ->disabled(),
                TextInput::make('timezone')
                    ->disabled(),
                TextInput::make('emp_position')
                    ->disabled(),
                TextInput::make('sex')
                    ->required()
                    ->disabled(),
                TextInput::make('first_name')
                    ->required()
                    ->disabled(),
                TextInput::make('middle_name')
                    ->disabled(),
                TextInput::make('last_name')
                    ->disabled(),
                TextInput::make('fullname')
                    ->required()
                    ->disabled(),
                TextInput::make('worklocation')
                    ->disabled(),
                Toggle::make('emp_active_status')
                    ->required()
                    ->disabled(),
                TextInput::make('emp_status')
                    ->disabled(),
                TextInput::make('area_outlet'),
                TextInput::make('regional_manager_name'),
                TextInput::make('moodle_student_id')
                    ->disabled(),
                DateTimePicker::make('last_moodle_sync')
                    ->disabled(),
            ]);
    }
}
