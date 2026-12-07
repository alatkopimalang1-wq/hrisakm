<?php

namespace App\Filament\Resources\WorkShifts\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class WorkShiftsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode')
                    ->badge()
                    ->color('primary')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Shift')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('start_time')
                    ->label('Jam Masuk')
                    ->time('H:i'),
                TextColumn::make('end_time')
                    ->label('Jam Pulang')
                    ->time('H:i'),
                TextColumn::make('scan_in_start')
                    ->label('Deteksi Scan Mulai')
                    ->time('H:i'),
                TextColumn::make('scan_in_end')
                    ->label('Deteksi Scan Selesai')
                    ->time('H:i'),
                TextColumn::make('tolerance_minutes')
                    ->label('Toleransi')
                    ->suffix(' mnt'),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
