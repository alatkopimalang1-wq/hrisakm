<?php

namespace App\Filament\Resources\Payrolls\RelationManagers;

use App\Models\PayrollItem;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    protected static ?string $title = 'Rincian Gaji & Slip Karyawan';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('base_salary')
                    ->label('Gaji Pokok')
                    ->prefix('Rp')
                    ->numeric()
                    ->required(),
                TextInput::make('allowance')
                    ->label('Tunjangan')
                    ->prefix('Rp')
                    ->numeric()
                    ->required(),
                TextInput::make('bonus')
                    ->label('Bonus / Insentif')
                    ->prefix('Rp')
                    ->numeric()
                    ->default(0)
                    ->required(),
                TextInput::make('overtime_pay')
                    ->label('Uang Lembur')
                    ->prefix('Rp')
                    ->numeric()
                    ->default(0)
                    ->required(),
                TextInput::make('late_penalty_total')
                    ->label('Total Denda Telat')
                    ->prefix('Rp')
                    ->numeric()
                    ->default(0)
                    ->required(),
                TextInput::make('other_deduction')
                    ->label('Potongan Lain (Kasbon / dll)')
                    ->prefix('Rp')
                    ->numeric()
                    ->default(0)
                    ->required(),
                TextInput::make('deduction_notes')
                    ->label('Keterangan Potongan')
                    ->maxLength(255)
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('employee.name')
                    ->label('Karyawan')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('total_present_days')
                    ->label('Hadir')
                    ->suffix(' hr'),
                TextColumn::make('total_late_minutes')
                    ->label('Total Telat')
                    ->suffix(' mnt')
                    ->color(fn (int $state): string => $state > 0 ? 'warning' : 'gray'),
                TextColumn::make('base_salary')
                    ->label('Gaji Pokok')
                    ->money('IDR', locale: 'id'),
                TextColumn::make('allowance')
                    ->label('Tunjangan')
                    ->money('IDR', locale: 'id')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('bonus')
                    ->label('Bonus')
                    ->money('IDR', locale: 'id')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('late_penalty_total')
                    ->label('Denda Telat')
                    ->money('IDR', locale: 'id')
                    ->color('danger'),
                TextColumn::make('other_deduction')
                    ->label('Pot. Lain')
                    ->money('IDR', locale: 'id')
                    ->color('danger'),
                TextColumn::make('net_salary')
                    ->label('Gaji Bersih')
                    ->money('IDR', locale: 'id')
                    ->weight('bold')
                    ->color('success'),
            ])
            ->recordActions([
                EditAction::make()
                    ->after(function (PayrollItem $record): void {
                        $record->recalculateNetSalary();
                    }),
                Action::make('printSlip')
                    ->label('Slip Gaji')
                    ->icon('heroicon-o-printer')
                    ->color('info')
                    ->url(fn (PayrollItem $record): string => route('payslip.show', $record))
                    ->openUrlInNewTab(),
            ]);
    }
}
