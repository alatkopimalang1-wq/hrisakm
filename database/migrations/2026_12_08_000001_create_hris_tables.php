<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hr_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::create('work_shifts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 20)->unique();
            $table->time('start_time');
            $table->time('end_time');
            $table->time('scan_in_start');
            $table->time('scan_in_end');
            $table->unsignedInteger('tolerance_minutes')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('fingerspot_pin', 50)->unique();
            $table->string('position')->nullable();
            $table->string('department')->nullable();
            $table->string('phone', 30)->nullable();
            $table->date('join_date')->nullable();
            $table->unsignedBigInteger('base_salary')->default(0);
            $table->unsignedBigInteger('allowance')->default(0);
            $table->unsignedBigInteger('overtime_rate_per_hour')->default(0);
            $table->string('bank_name')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_account_holder')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->id();
            $table->string('cloud_id', 64)->nullable()->index();
            $table->string('fingerspot_pin', 50)->index();
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->dateTime('scanned_at')->index();
            $table->string('verify_mode', 30)->nullable();
            $table->string('status_scan', 30)->nullable();
            $table->string('source', 30)->default('webhook');
            $table->json('raw_payload')->nullable();
            $table->timestamps();

            $table->unique(['cloud_id', 'fingerspot_pin', 'scanned_at'], 'attendance_logs_unique_scan');
        });

        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('work_date')->index();
            $table->foreignId('work_shift_id')->nullable()->constrained('work_shifts')->nullOnDelete();
            $table->dateTime('check_in_at')->nullable();
            $table->dateTime('check_out_at')->nullable();
            $table->string('status', 30)->default('present'); // present, late, leave, sick, alpha, off
            $table->unsignedInteger('late_minutes')->default(0);
            $table->unsignedBigInteger('late_penalty_amount')->default(0);
            $table->unsignedInteger('overtime_minutes')->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_manual_override')->default(false);
            $table->timestamps();

            $table->unique(['employee_id', 'work_date']);
        });

        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('period_month');
            $table->unsignedSmallInteger('period_year');
            $table->date('period_start');
            $table->date('period_end');
            $table->string('status', 20)->default('draft'); // draft, finalized, paid
            $table->text('notes')->nullable();
            $table->dateTime('finalized_at')->nullable();
            $table->timestamps();

            $table->unique(['period_year', 'period_month']);
        });

        Schema::create('payroll_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payroll_id')->constrained('payrolls')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->unsignedBigInteger('base_salary')->default(0);
            $table->unsignedBigInteger('allowance')->default(0);
            $table->unsignedBigInteger('bonus')->default(0);
            $table->unsignedBigInteger('overtime_pay')->default(0);
            $table->unsignedInteger('total_present_days')->default(0);
            $table->unsignedInteger('total_late_days')->default(0);
            $table->unsignedInteger('total_late_minutes')->default(0);
            $table->unsignedBigInteger('late_penalty_total')->default(0);
            $table->unsignedBigInteger('other_deduction')->default(0);
            $table->string('deduction_notes')->nullable();
            $table->unsignedBigInteger('net_salary')->default(0);
            $table->timestamps();

            $table->unique(['payroll_id', 'employee_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_items');
        Schema::dropIfExists('payrolls');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('attendance_logs');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('work_shifts');
        Schema::dropIfExists('hr_settings');
    }
};
