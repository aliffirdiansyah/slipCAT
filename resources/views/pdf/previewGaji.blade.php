<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
        }

        body {
            position: relative;
        }

        .page-wrapper {
            margin-top: 20px;
            padding: 10px 15px 60px 15px;
        }

        .logo {
            position: absolute;
            top: 10px;
            left: 15px;
            height: 90px;
        }

        .confidential {
            position: absolute;
            top: 10px;
            right: 15px;
            color: red;
            font-weight: bold;
            font-size: 14px;
        }

        .watermark {
            position: fixed;
            top: 50%;
            left: 50%;
            opacity: 0.06;
            font-size: 120px;
            color: #000;
            transform: translate(-50%, -50%) rotate(-30deg);
            z-index: -1;
            white-space: nowrap;
            text-align: center;
        }

        h1 {
            text-align: left;
            margin: 90px 0 10px 0;
            font-size: 32px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .table1 {
            margin-top: 10px;
        }

        .table2 {
            width: 25%;
            margin-top: 10px;
        }

        th, td {
            padding: 4px;
            vertical-align: top;
        }

        .gray-bg {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .right {
            text-align: right;
        }

        .take-home {
            text-align: right;
            font-size: 18px;
            font-weight: bold;
            margin-top: 10px;
        }

        footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 10px 20px;
            font-weight: bold;
            font-size: 10px;
            color: #333;
            border-top: 1px solid #ccc;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>
    <div class="page-wrapper">
        <img src="{{ public_path('images/CAT_Logo.png') }}" class="logo" alt="Company Logo">
        <div class="confidential">*confidential/rahasia</div>
        <div class="watermark">SLIP GAJI</div>
        <h1 >{{ $daerah }}</h1>
        <table>
            <tr>
                <td><strong>Payroll cut off</strong></td><td>:</td><td>{{ $bulanIni }} - {{ $bulanDepan }}</td>
                <td><strong>ID - Nama</strong></td><td>:</td><td>{{ $idKaryawan }} - {{ isset($nama) ? \Illuminate\Support\Str::title($nama) : '-' }}</td>
                <td><strong>Job Position</strong></td><td>:</td><td>{{ $jabatan == 'AMT 1' ? 'AMT I' : ($jabatan == 'AMT 2' ? 'AMT II' : '-') }}</td>
            </tr>
            <tr>
                <td><strong>Grade / Level</strong></td><td>:</td><td>{{ $jabatan == 'AMT 1' ? 'Supir' : ($jabatan == 'AMT 2' ? 'Kernet' : '-') }}</td>
                <td><strong>Organization</strong></td><td>:</td><td colspan="4">AWAK MOBIL TANGKI</td>
            </tr>
        </table>

        @php
            $earnings = [];
            if ($payroll->upahTetap) $earnings[] = ['label' => 'Upah Tetap', 'value' => $payroll->upahTetap];
            if ($payroll->tunjanganJabatan) $earnings[] = ['label' => 'Tunjangan Jabatan', 'value' => $payroll->tunjanganJabatan];
            if ($payroll->tunjanganMakan) $earnings[] = ['label' => 'Tunjangan Makan', 'value' => $payroll->tunjanganMakan];
            if ($payroll->tunjanganDaerah) $earnings[] = ['label' => 'Tunjangan Daerah', 'value' => $payroll->tunjanganDaerah];
            if ($payroll->tunjanganPulsa) $earnings[] = ['label' => 'Tunjangan Pulsa', 'value' => $payroll->tunjanganPulsa];
            if ($payroll->tunjanganVariable) $earnings[] = ['label' => 'Tunjangan Variable', 'value' => $payroll->tunjanganVariable];
            if ($payroll->tunjangan) $earnings[] = ['label' => 'Tunjangan', 'value' => $payroll->tunjangan];
            if ($payroll->performasi) $earnings[] = ['label' => 'Performasi', 'value' => $payroll->performasi];
            if ($payroll->insentif3) $earnings[] = ['label' => 'Insentif 3', 'value' => $payroll->insentif3];
            if ($payroll->insentif) $earnings[] = ['label' => 'Insentif', 'value' => $payroll->insentif];
            if ($payroll->pba) $earnings[] = ['label' => 'PBA', 'value' => $payroll->pba];

            $deductions = [];
            if ($payroll->potAdmin) $deductions[] = ['label' => 'Potongan Admin', 'value' => $payroll->potAdmin];
            if ($payroll->potHariKerja) $deductions[] = ['label' => 'Potongan Hari Kerja', 'value' => $payroll->potHariKerja];
            if ($payroll->potKeterlambatan) $deductions[] = ['label' => 'Potongan Keterlambatan', 'value' => $payroll->potKeterlambatan];
            if ($payroll->potPinjaman) $deductions[] = ['label' => 'Potongan Pinjaman', 'value' => $payroll->potPinjaman];
            if ($payroll->potPph21) $deductions[] = ['label' => 'Potongan PPh 21', 'value' => $payroll->potPph21];
            if ($potBpjs_Jamsostek) $deductions[] = ['label' => 'Potongan BPJS/Jamsostek', 'value' => $potBpjs_Jamsostek];

            $maxRows = max(count($earnings), count($deductions));
        @endphp

        <table class="table1">
            <tr class="gray-bg">
                <th colspan="2">Earnings</th>
                <th colspan="2">Deductions</th>
            </tr>

            @for ($i = 0; $i < $maxRows; $i++)
                <tr>
                    @if(isset($earnings[$i]))
                        <td>{{ $earnings[$i]['label'] }}</td>
                        <td class="right">{{ number_format($earnings[$i]['value'], 0, ',', '.') }}</td>
                    @else
                        <td></td><td></td>
                    @endif

                    @if(isset($deductions[$i]))
                        <td>{{ $deductions[$i]['label'] }}</td>
                        <td class="right">{{ number_format($deductions[$i]['value'], 0, ',', '.') }}</td>
                    @else
                        <td></td><td></td>
                    @endif
                </tr>
            @endfor

            <tr class="gray-bg">
                <td><strong>Total Earnings</strong></td>
                <td class="right"><strong>Rp{{ number_format(collect($earnings)->sum('value'), 0, ',', '.') }}</strong></td>
                <td><strong>Total Deductions</strong></td>
                <td class="right"><strong>Rp{{ number_format(collect($deductions)->sum('value'), 0, ',', '.') }}</strong></td>
            </tr>
        </table>

        <div class="take-home">
            Take Home Pay: Rp{{ number_format(collect($earnings)->sum('value') - collect($deductions)->sum('value'), 0, ',', '.') }}
        </div>

        <table class="table2">
            <tr class="gray-bg">
                <td colspan="2"><strong>Benefits</strong></td>
            </tr>
            <tr><td>KM Aktual</td><td class="right">{{ number_format($payroll->kmAktual ?? 0, 0, ',', '.') }}</td></tr>
            <tr><td>RIT</td><td class="right">{{ number_format($payroll->rit ?? 0, 0, ',', '.') }}</td></tr>
            <tr><td>KL</td><td class="right">{{ number_format($payroll->kl ?? 0, 0, ',', '.') }}</td></tr>
            <tr><td>Jumlah SPBU</td><td class="right">{{ number_format($payroll->jmlSpbu ?? 0, 0, ',', '.') }}</td></tr>
        </table>
    </div>

    <footer>
        <p>*These are the benefits you'll get from the company, but not included in your take-home pay (THP).</p>
    <p>THIS IS COMPUTER GENERATED PRINTOUT AND NO SIGNATURE IS REQUIRED</p>
    <p>PLEASE NOTE THAT THE CONTENTS OF THIS STATEMENT SHOULD BE TREATED WITH ABSOLUTE CONFIDENTIALITY EXCEPT TO THE EXTENT YOU ARE REQUIRED TO
    MAKE DISCLOSURE FOR ANY TAX, LEGAL, OR REGULATORY PURPOSES. ANY BREACH OF THIS CONFIDENTIALITY OBLIGATION WILL BE DEALT WITH SERIOUSLY, WHICH
    MAY INVOLVE DISCIPLINARY ACTION BEING TAKEN.</p>

    <p>HARAP DIPERHATIKAN, ISI PERNYATAAN INI ADALAH RAHASIA KECUALI ANDA DIMINTA UNTUK MENGUNGKAPKANNYA UNTUK KEPERLUAN PAJAK, HUKUM, ATAU
    KEPENTINGAN PEMERINTAH. SETIAP PELANGGARAN ATAS KEWAJIBAN MENJAGA KERAHASIAAN INI AKAN DIKENAKAN SANKSI, YANG MUNGKIN BERUPA TINDAKAN
    KEDISIPLINAN.</p>
    </footer>
</body>
</html>
