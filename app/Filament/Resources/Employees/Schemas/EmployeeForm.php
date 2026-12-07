<?php

namespace App\Filament\Resources\Employees\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EmployeeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profil & ID Mesin Fingerspot')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('fingerspot_pin')
                            ->label('PIN / ID Mesin Fingerspot')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(50)
                            ->helperText('Harus sama persis dengan PIN/ID karyawan di mesin Fingerspot Revo W-230N.'),
                        TextInput::make('position')
                            ->label('Jabatan')
                            ->placeholder('Contoh: Barista, Kasir, Roaster')
                            ->maxLength(255),
                        TextInput::make('department')
                            ->label('Divisi / Bagian')
                            ->placeholder('Contoh: Operasional, Kitchen, Gudang')
                            ->maxLength(255),
                        TextInput::make('phone')
                            ->label('No. WhatsApp / HP')
                            ->tel()
                            ->maxLength(30),
                        DatePicker::make('join_date')
                            ->label('Tanggal Bergabung'),
                        Toggle::make('is_active')
                            ->label('Karyawan Aktif')
                            ->default(true)
                            ->required(),
                    ]),

                Section::make('Komponen Gaji Bulanan & Rekening')
                    ->columns(3)
                    ->schema([
                        TextInput::make('base_salary')
                            ->label('Gaji Pokok (Bulanan)')
                            ->prefix('Rp')
                            ->numeric()
                            ->required()
                            ->default(0),
                        TextInput::make('allowance')
                            ->label('Tunjangan Tetap')
                            ->prefix('Rp')
                            ->numeric()
                            ->required()
                            ->default(0),
                        TextInput::make('overtime_rate_per_hour')
                            ->label('Tarif Lembur / Jam (Opsional)')
                            ->prefix('Rp')
                            ->numeric()
                            ->required()
                            ->default(0),
                        TextInput::make('bank_name')
                            ->label('Nama Bank')
                            ->placeholder('BCA / BRI / Mandiri')
                            ->maxLength(255),
                        TextInput::make('bank_account_number')
                            ->label('Nomor Rekening')
                            ->maxLength(255),
                        TextInput::make('bank_account_holder')
                            ->label('Atas Nama Rekening')
                            ->maxLength(255),
                    ]),
            ]);
    }
}
