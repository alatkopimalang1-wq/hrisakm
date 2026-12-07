<?php

namespace App\Filament\Resources\Payrolls\Pages;

use App\Filament\Resources\Payrolls\PayrollResource;
use App\Services\PayrollGeneratorService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListPayrolls extends ListRecords
{
    protected static string $resource = PayrollResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generatePayroll')
                ->label('Generate Gaji Bulanan')
                ->icon('heroicon-o-calculator')
                ->color('primary')
                ->form([
                    Select::make('month')
                        ->label('Bulan')
                        ->options([
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
                        ])
                        ->default((int) now()->month)
                        ->required(),
                    TextInput::make('year')
                        ->label('Tahun')
                        ->numeric()
                        ->default((int) now()->year)
                        ->required(),
                ])
                ->action(function (array $data, PayrollGeneratorService $generator): void {
                    $payroll = $generator->generateForPeriod((int) $data['month'], (int) $data['year']);

                    Notification::make()
                        ->title('Payroll Periode ' . $payroll->period_label . ' Berhasil Dibuat')
                        ->body('Klik "Rincian & Slip Gaji" untuk meninjau denda telat, bonus, atau mencetak slip gaji.')
                        ->success()
                        ->send();

                    $this->redirect(PayrollResource::getUrl('edit', ['record' => $payroll]));
                }),
        ];
    }
}
