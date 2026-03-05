<?php

namespace App\Filament\Resources\IntegrationLogs\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class IntegrationLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('employee_moodle_id')
                    ->required(),
                TextInput::make('action')
                    ->required(),
                TextInput::make('status')
                    ->required(),
                Textarea::make('message')
                    ->columnSpanFull(),
            ]);
    }
}
