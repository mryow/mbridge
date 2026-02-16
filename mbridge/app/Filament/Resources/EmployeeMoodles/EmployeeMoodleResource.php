<?php

namespace App\Filament\Resources\EmployeeMoodles;

use App\Filament\Resources\EmployeeMoodles\Pages\CreateEmployeeMoodle;
use App\Filament\Resources\EmployeeMoodles\Pages\EditEmployeeMoodle;
use App\Filament\Resources\EmployeeMoodles\Pages\ListEmployeeMoodles;
use App\Filament\Resources\EmployeeMoodles\Schemas\EmployeeMoodleForm;
use App\Filament\Resources\EmployeeMoodles\Tables\EmployeeMoodlesTable;
use App\Models\EmployeeMoodle;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EmployeeMoodleResource extends Resource
{
    protected static ?string $model = EmployeeMoodle::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return EmployeeMoodleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EmployeeMoodlesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEmployeeMoodles::route('/'),
            'create' => CreateEmployeeMoodle::route('/create'),
            'edit' => EditEmployeeMoodle::route('/{record}/edit'),
        ];
    }
}
