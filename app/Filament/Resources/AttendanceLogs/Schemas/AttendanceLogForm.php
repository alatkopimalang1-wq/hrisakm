<?php

namespace App\Filament\Resources\AttendanceLogs\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class AttendanceLogForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('cloud_id'),
                TextInput::make('fingerspot_pin')
                    ->required(),
                Select::make('employee_id')
                    ->relationship('employee', 'name'),
                DateTimePicker::make('scanned_at')
                    ->required(),
                TextInput::make('verify_mode'),
                TextInput::make('status_scan'),
                TextInput::make('source')
                    ->required()
                    ->default('webhook'),
                Textarea::make('raw_payload')
                    ->columnSpanFull(),
            ]);
    }
}
