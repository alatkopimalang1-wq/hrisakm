<?php

namespace App\Filament\Pages;

use App\Models\HrSetting;
use App\Services\FingerspotService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FingerspotSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Pengaturan Fingerspot & Denda';

    protected static ?string $title = 'Pengaturan Fingerspot & Denda Telat';

    protected static ?int $navigationSort = 6;

    protected string $view = 'filament.pages.fingerspot-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'company_name' => HrSetting::getValue('company_name', 'Alat Kopi Malang'),
            'webhook_url' => url('/api/fingerspot/webhook'),
            'fingerspot_cloud_id' => HrSetting::getValue('fingerspot_cloud_id', 'C263045107200B2D'),
            'fingerspot_api_token' => HrSetting::getValue('fingerspot_api_token', ''),
            'fingerspot_api_base_url' => HrSetting::getValue('fingerspot_api_base_url', 'https://developer.fingerspot.io/api'),
            'fingerspot_webhook_secret' => HrSetting::getValue('fingerspot_webhook_secret', ''),
            'late_tolerance_minutes' => HrSetting::getValue('late_tolerance_minutes', '0'),
            'late_penalty_per_minute' => HrSetting::getValue('late_penalty_per_minute', '1000'),
            'min_checkout_gap_minutes' => HrSetting::getValue('min_checkout_gap_minutes', '60'),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Integrasi Fingerspot Cloud (Revo W-230N)')
                    ->description('Salin End Point Webhook di bawah ini ke halaman pengaturan mesin di Fingerspot Cloud.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('webhook_url')
                            ->label('End Point Webhook URL (Untuk ditempel di Fingerspot)')
                            ->readOnly()
                            ->copyable()
                            ->columnSpanFull()
                            ->helperText('Masukkan URL ini ke kolom "End Point Webhook" di dashboard Fingerspot (gunakan domain HTTPS saat sudah online).'),
                        TextInput::make('fingerspot_cloud_id')
                            ->label('Cloud ID Mesin')
                            ->required()
                            ->placeholder('C263045107200B2D'),
                        TextInput::make('fingerspot_api_token')
                            ->label('API Token Fingerspot')
                            ->password()
                            ->revealable()
                            ->placeholder('Tempel API Token dari akun Fingerspot.io'),
                        TextInput::make('fingerspot_api_base_url')
                            ->label('Base URL API Fingerspot')
                            ->required()
                            ->default('https://developer.fingerspot.io/api'),
                        TextInput::make('fingerspot_webhook_secret')
                            ->label('Secret Key Webhook (Opsional)')
                            ->helperText('Kosongkan jika webhook Fingerspot tidak mengirim header X-Webhook-Secret.'),
                    ]),

                Section::make('Aturan Keterlambatan & Gaji')
                    ->columns(3)
                    ->schema([
                        TextInput::make('company_name')
                            ->label('Nama Perusahaan (Untuk Slip Gaji)')
                            ->required(),
                        TextInput::make('late_tolerance_minutes')
                            ->label('Toleransi Telat (Menit)')
                            ->numeric()
                            ->required()
                            ->default(0)
                            ->helperText('Isi 0 jika langsung dihitung telat lewat jam masuk.'),
                        TextInput::make('late_penalty_per_minute')
                            ->label('Denda Telat per Menit (Rp)')
                            ->prefix('Rp')
                            ->numeric()
                            ->required()
                            ->default(1000),
                        TextInput::make('min_checkout_gap_minutes')
                            ->label('Jeda Minimal Scan Pulang (Menit)')
                            ->numeric()
                            ->required()
                            ->default(60)
                            ->helperText('Mencegah double-tap jari dalam beberapa menit dianggap jam pulang.'),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ([
            'company_name',
            'fingerspot_cloud_id',
            'fingerspot_api_token',
            'fingerspot_api_base_url',
            'fingerspot_webhook_secret',
            'late_tolerance_minutes',
            'late_penalty_per_minute',
            'min_checkout_gap_minutes',
        ] as $key) {
            HrSetting::setValue($key, $state[$key] ?? '');
        }

        Notification::make()
            ->title('Pengaturan Berhasil Disimpan')
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('testSyncToday')
                ->label('Test Tarik Log Hari Ini')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('info')
                ->action(function (FingerspotService $fingerspot): void {
                    $result = $fingerspot->syncAttendanceLogs(now()->startOfDay(), now()->endOfDay());

                    Notification::make()
                        ->title($result['success'] ? 'Koneksi API Berhasil' : 'Gagal Menarik Data')
                        ->body($result['message'])
                        ->{$result['success'] ? 'success' : 'danger'}()
                        ->send();
                }),
        ];
    }
}
