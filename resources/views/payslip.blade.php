<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji - {{ $item->employee->name }} ({{ $item->payroll->period_label }})</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f4f6;
            color: #111827;
            margin: 0;
            padding: 24px;
        }
        .sheet {
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 2px solid #2563eb;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .company { font-size: 20px; font-weight: 700; color: #1e40af; }
        .doc-title { font-size: 18px; font-weight: 700; text-align: right; }
        .period { font-size: 13px; color: #6b7280; text-align: right; margin-top: 4px; }
        .meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 24px;
            margin-bottom: 24px;
            font-size: 14px;
        }
        .meta-row { display: flex; justify-content: space-between; border-bottom: 1px dashed #e5e7eb; padding-bottom: 4px; }
        .meta-label { color: #6b7280; }
        .meta-val { font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 14px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; }
        th { background: #eff6ff; color: #1e40af; text-align: left; font-weight: 600; }
        .right { text-align: right; }
        .deduction { color: #dc2626; }
        .total-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 18px;
            font-weight: 700;
            color: #1e3a8a;
        }
        .actions { text-align: center; margin-top: 20px; }
        .btn-print {
            background: #2563eb;
            color: #fff;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { box-shadow: none; border: none; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="header">
            <div>
                <div class="company">{{ $companyName }}</div>
                <div style="font-size: 13px; color: #6b7280; margin-top: 4px;">Slip Gaji Karyawan</div>
            </div>
            <div>
                <div class="doc-title">SLIP GAJI</div>
                <div class="period">Periode: {{ $item->payroll->period_label }}</div>
            </div>
        </div>

        <div class="meta">
            <div class="meta-row"><span class="meta-label">Nama</span><span class="meta-val">{{ $item->employee->name }}</span></div>
            <div class="meta-row"><span class="meta-label">PIN Mesin</span><span class="meta-val">{{ $item->employee->fingerspot_pin }}</span></div>
            <div class="meta-row"><span class="meta-label">Jabatan</span><span class="meta-val">{{ $item->employee->position ?: '-' }}</span></div>
            <div class="meta-row"><span class="meta-label">Total Hadir</span><span class="meta-val">{{ $item->total_present_days }} hari</span></div>
            <div class="meta-row"><span class="meta-label">Terlambat</span><span class="meta-val">{{ $item->total_late_days }} hari ({{ $item->total_late_minutes }} menit)</span></div>
            <div class="meta-row"><span class="meta-label">Rekening</span><span class="meta-val">{{ $item->employee->bank_name ? "{$item->employee->bank_name} - {$item->employee->bank_account_number}" : '-' }}</span></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Komponen</th>
                    <th class="right">Nominal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gaji Pokok</td>
                    <td class="right">Rp {{ number_format($item->base_salary, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Tunjangan Tetap</td>
                    <td class="right">Rp {{ number_format($item->allowance, 0, ',', '.') }}</td>
                </tr>
                @if ($item->bonus > 0)
                <tr>
                    <td>Bonus / Insentif</td>
                    <td class="right">Rp {{ number_format($item->bonus, 0, ',', '.') }}</td>
                </tr>
                @endif
                @if ($item->overtime_pay > 0)
                <tr>
                    <td>Uang Lembur</td>
                    <td class="right">Rp {{ number_format($item->overtime_pay, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr>
                    <td class="deduction">Potongan Denda Telat ({{ $item->total_late_minutes }} menit)</td>
                    <td class="right deduction">- Rp {{ number_format($item->late_penalty_total, 0, ',', '.') }}</td>
                </tr>
                @if ($item->other_deduction > 0)
                <tr>
                    <td class="deduction">Potongan Lain{{ $item->deduction_notes ? " ({$item->deduction_notes})" : '' }}</td>
                    <td class="right deduction">- Rp {{ number_format($item->other_deduction, 0, ',', '.') }}</td>
                </tr>
                @endif
            </tbody>
        </table>

        <div class="total-box">
            <span>TOTAL GAJI DITERIMA</span>
            <span>Rp {{ number_format($item->net_salary, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="actions">
        <button class="btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>
</body>
</html>
