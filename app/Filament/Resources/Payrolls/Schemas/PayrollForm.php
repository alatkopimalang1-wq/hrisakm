<?php

namespace App\Filament\Resources\Payrolls\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PayrollForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Periode Penggajian')
                    ->columns(2)
                    ->schema([
                        Select::make('period_month')
                            ->label('Bulan')
                            ->options([
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                            ])
                            ->required()
                            ->disabledOn('edit'),
                        TextInput::make('period_year')
                            ->label('Tahun')
                            ->numeric()
                            ->required()
                            ->disabledOn('edit'),
                        DatePicker::make('period_start')
                            ->label('Tanggal Mulai')
                            ->required(),
                        DatePicker::make('period_end')
                            ->label('Tanggal Selesai')
                            ->required(),
                        Select::make('status')
                            ->label('Status Pembayaran')
                            ->options([
                                'draft' => 'Draft',
                                'finalized' => 'Final (Siap Bayar)',
                                'paid' => 'Sudah Dibayar',
                            ])
                            ->required()
                            ->default('draft'),
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
