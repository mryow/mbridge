<?php

namespace App\Filament\Resources\EmployeeMoodles\Pages;

use App\Filament\Resources\EmployeeMoodles\EmployeeMoodleResource;
use Filament\Resources\Pages\ListRecords;

class ListEmployeeMoodles extends ListRecords
{
    protected static string $resource = EmployeeMoodleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // No create action
        ];
    }
}
