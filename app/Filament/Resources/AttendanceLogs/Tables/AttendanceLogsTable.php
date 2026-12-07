<?php

namespace App\Filament\Resources\AttendanceLogs\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AttendanceLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('scanned_at', 'desc')
            ->columns([
                TextColumn::make('scanned_at')
                    ->label('Waktu Scan')
                    ->dateTime('d M Y H:i:s')
                    ->sortable(),
                TextColumn::make('fingerspot_pin')
                    ->label('PIN Mesin')
                    ->badge()
                    ->color('primary')
                    ->searchable(),
                TextColumn::make('employee.name')
                    ->label('Karyawan')
                    ->placeholder('Belum terdaftar')
                    ->searchable(),
                TextColumn::make('cloud_id')
                    ->label('Cloud ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('source')
                    ->label('Sumber')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'webhook' => 'success',
                        'api_sync' => 'info',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('source')
                    ->label('Sumber Log')
                    ->options([
                        'webhook' => 'Webhook Real-time',
                        'api_sync' => 'Tarik API Fingerspot',
                        'manual' => 'Manual',
                    ]),
            ]);
    }
}
