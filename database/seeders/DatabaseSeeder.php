<?php

namespace Database\Seeders;

use App\Models\HrSetting;
use App\Models\User;
use App\Models\WorkShift;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@alatkopimalang.co.id'],
            [
                'name' => 'Admin HRIS',
                'password' => Hash::make('password'),
            ]
        );

        WorkShift::query()->updateOrCreate(
            ['code' => 'S1'],
            [
                'name' => 'Shift 1 (Pagi)',
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'scan_in_start' => '06:00:00',
                'scan_in_end' => '12:30:00',
                'tolerance_minutes' => 0,
                'is_active' => true,
            ]
        );

        WorkShift::query()->updateOrCreate(
            ['code' => 'S2'],
            [
                'name' => 'Shift 2 (Siang)',
                'start_time' => '15:00:00',
                'end_time' => '23:00:00',
                'scan_in_start' => '12:31:00',
                'scan_in_end' => '20:00:00',
                'tolerance_minutes' => 0,
                'is_active' => true,
            ]
        );

        foreach (HrSetting::defaults() as $key => $value) {
            HrSetting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
