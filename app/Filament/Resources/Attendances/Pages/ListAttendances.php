<?php

namespace App\Filament\Resources\Attendances\Pages;

use App\Filament\Resources\Attendances\AttendanceResource;
use App\Services\AttendanceProcessorService;
use App\Services\FingerspotService;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListAttendances extends ListRecords
{
    protected static string $resource = AttendanceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncFingerspot')
                ->label('Tarik Data Fingerspot')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->form([
                    DatePicker::make('start_date')
                        ->label('Dari Tanggal')
                        ->default(now()->startOfMonth())
                        ->required(),
                    DatePicker::make('end_date')
                        ->label('Sampai Tanggal')
                        ->default(now())
                        ->required(),
                ])
                ->action(function (array $data, FingerspotService $fingerspot): void {
                    $result = $fingerspot->syncAttendanceLogs(
                        Carbon::parse($data['start_date']),
                        Carbon::parse($data['end_date'])
                    );

                    Notification::make()
                        ->title($result['success'] ? 'Sinkronisasi Selesai' : 'Sinkronisasi Gagal')
                        ->body($result['message'])
                        ->{$result['success'] ? 'success' : 'danger'}()
                        ->send();
                }),

            Action::make('reprocessLogs')
                ->label('Hitung Ulang Denda & Shift')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->form([
                    DatePicker::make('start_date')
                        ->label('Dari Tanggal')
                        ->default(now()->startOfMonth())
                        ->required(),
                    DatePicker::make('end_date')
                        ->label('Sampai Tanggal')
                        ->default(now())
                        ->required(),
                ])
                ->action(function (array $data, AttendanceProcessorService $processor): void {
                    $count = $processor->reprocessDateRange(
                        Carbon::parse($data['start_date']),
                        Carbon::parse($data['end_date'])
                    );

                    Notification::make()
                        ->title('Perhitungan Ulang Selesai')
                        ->body("{$count} data absensi berhasil diproses ulang sesuai pengaturan shift & denda terbaru.")
                        ->success()
                        ->send();
                }),

            CreateAction::make()->label('Input Absensi Manual'),
        ];
    }
}
