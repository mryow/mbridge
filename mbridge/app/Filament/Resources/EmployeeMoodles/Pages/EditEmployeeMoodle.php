<?php

namespace App\Filament\Resources\EmployeeMoodles\Pages;

use App\Filament\Resources\EmployeeMoodles\EmployeeMoodleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEmployeeMoodle extends EditRecord
{
    protected static string $resource = EmployeeMoodleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
