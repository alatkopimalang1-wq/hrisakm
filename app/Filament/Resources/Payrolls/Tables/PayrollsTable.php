<?php

namespace App\Filament\Resources\Payrolls\Tables;

use App\Models\Payroll;
use App\Services\PayrollGeneratorService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PayrollsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('period_year', 'desc')
            ->columns([
                TextColumn::make('period_label')
                    ->label('Periode Gaji')
                    ->weight('bold'),
                TextColumn::make('period_start')
                    ->label('Mulai')
                    ->date('d M Y'),
                TextColumn::make('period_end')
                    ->label('Selesai')
                    ->date('d M Y'),
                TextColumn::make('items_count')
                    ->label('Jml Karyawan')
                    ->counts('items')
                    ->suffix(' org'),
                TextColumn::make('items_sum_late_penalty_total')
                    ->label('Total Denda Telat')
                    ->sum('items', 'late_penalty_total')
                    ->money('IDR', locale: 'id')
                    ->color('danger'),
                TextColumn::make('items_sum_net_salary')
                    ->label('Total Gaji Bersih')
                    ->sum('items', 'net_salary')
                    ->money('IDR', locale: 'id')
                    ->weight('bold')
                    ->color('success'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'Draft',
                        'finalized' => 'Final',
                        'paid' => 'Lunas',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'draft' => 'warning',
                        'finalized' => 'info',
                        'paid' => 'success',
                        default => 'gray',
                    }),
            ])
            ->recordActions([
                Action::make('recalculate')
                    ->label('Hitung Ulang')
                    ->icon('heroicon-o-arrow-path')
                    ->color('gray')
                    ->visible(fn (Payroll $record): bool => $record->status === 'draft')
                    ->requiresConfirmation()
                    ->action(function (Payroll $record, PayrollGeneratorService $generator): void {
                        $generator->generateForPeriod($record->period_month, $record->period_year);

                        Notification::make()
                            ->title('Gaji Berhasil Dihitung Ulang')
                            ->success()
                            ->send();
                    }),
                EditAction::make()->label('Rincian & Slip Gaji'),
            ]);
    }
}
