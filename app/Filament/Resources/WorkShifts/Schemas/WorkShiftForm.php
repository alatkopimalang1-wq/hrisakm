<?php

namespace App\Filament\Resources\WorkShifts\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class WorkShiftForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Jadwal Shift & Rentang Deteksi Scan')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Shift')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('code')
                            ->label('Kode Shift')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(20),
                        TimePicker::make('start_time')
                            ->label('Jam Masuk')
                            ->seconds(false)
                            ->required(),
                        TimePicker::make('end_time')
                            ->label('Jam Pulang')
                            ->seconds(false)
                            ->required(),
                        TimePicker::make('scan_in_start')
                            ->label('Rentang Awal Scan Masuk')
                            ->helperText('Scan masuk mulai jam ini akan otomatis terdeteksi sebagai shift ini.')
                            ->seconds(false)
                            ->required(),
                        TimePicker::make('scan_in_end')
                            ->label('Rentang Akhir Scan Masuk')
                            ->seconds(false)
                            ->required(),
                        TextInput::make('tolerance_minutes')
                            ->label('Toleransi Telat Khusus Shift (Menit)')
                            ->helperText('Isi 0 untuk mengikuti pengaturan global.')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Shift Aktif')
                            ->default(true)
                            ->required(),
                    ]),
            ]);
    }
}
