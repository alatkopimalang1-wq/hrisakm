<?php

namespace App\Filament\Resources\Attendances\Schemas;

use App\Models\HrSetting;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AttendanceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Kehadiran Karyawan')
                    ->columns(2)
                    ->schema([
                        Select::make('employee_id')
                            ->label('Karyawan')
                            ->relationship('employee', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        DatePicker::make('work_date')
                            ->label('Tanggal Kerja')
                            ->required()
                            ->default(now()),
                        Select::make('work_shift_id')
                            ->label('Shift')
                            ->relationship('workShift', 'name')
                            ->preload(),
                        Select::make('status')
                            ->label('Status Kehadiran')
                            ->options([
                                'present' => 'Tepat Waktu',
                                'late' => 'Terlambat',
                                'leave' => 'Izin / Cuti',
                                'sick' => 'Sakit',
                                'alpha' => 'Alfa',
                                'off' => 'Libur',
                            ])
                            ->required()
                            ->default('present'),
                        DateTimePicker::make('check_in_at')
                            ->label('Jam Masuk')
                            ->seconds(false),
                        DateTimePicker::make('check_out_at')
                            ->label('Jam Pulang')
                            ->seconds(false),
                        TextInput::make('late_minutes')
                            ->label('Keterlambatan (Menit)')
                            ->numeric()
                            ->default(0)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set): void {
                                $rate = (int) HrSetting::getValue('late_penalty_per_minute', 1000);
                                $minutes = max(0, (int) $state);
                                $set('late_penalty_amount', $minutes * $rate);
                            }),
                        TextInput::make('late_penalty_amount')
                            ->label('Denda Telat (Rp)')
                            ->prefix('Rp')
                            ->numeric()
                            ->default(0),
                        TextInput::make('overtime_minutes')
                            ->label('Lembur (Menit)')
                            ->numeric()
                            ->default(0),
                        Toggle::make('is_manual_override')
                            ->label('Kunci Edit Manual (Tidak tertimpa sinkronisasi mesin)')
                            ->default(true),
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
