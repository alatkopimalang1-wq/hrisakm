<?php

namespace App\Filament\Resources\Attendances\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AttendancesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('work_date', 'desc')
            ->columns([
                TextColumn::make('work_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('employee.name')
                    ->label('Karyawan')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('workShift.name')
                    ->label('Shift')
                    ->badge()
                    ->color('info')
                    ->placeholder('-'),
                TextColumn::make('check_in_at')
                    ->label('Masuk')
                    ->time('H:i')
                    ->placeholder('-'),
                TextColumn::make('check_out_at')
                    ->label('Pulang')
                    ->time('H:i')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'present' => 'Tepat Waktu',
                        'late' => 'Terlambat',
                        'leave' => 'Izin / Cuti',
                        'sick' => 'Sakit',
                        'alpha' => 'Alfa',
                        'off' => 'Libur',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'present' => 'success',
                        'late' => 'warning',
                        'leave', 'sick' => 'info',
                        'alpha' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('late_minutes')
                    ->label('Telat')
                    ->suffix(' mnt')
                    ->sortable()
                    ->color(fn (int $state): string => $state > 0 ? 'warning' : 'gray'),
                TextColumn::make('late_penalty_amount')
                    ->label('Denda Telat')
                    ->money('IDR', locale: 'id')
                    ->sortable()
                    ->color(fn (int $state): string => $state > 0 ? 'danger' : 'gray'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'present' => 'Tepat Waktu',
                        'late' => 'Terlambat',
                        'leave' => 'Izin / Cuti',
                        'sick' => 'Sakit',
                        'alpha' => 'Alfa',
                    ]),
                SelectFilter::make('work_shift_id')
                    ->label('Shift')
                    ->relationship('workShift', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
