<?php

use App\Models\HrSetting;
use App\Models\PayrollItem;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

Route::get('/slip-gaji/{payrollItem}', function (PayrollItem $payrollItem) {
    $payrollItem->load(['employee', 'payroll']);

    return view('payslip', [
        'item' => $payrollItem,
        'companyName' => HrSetting::getValue('company_name', 'Alat Kopi Malang'),
    ]);
})->middleware('auth')->name('payslip.show');
