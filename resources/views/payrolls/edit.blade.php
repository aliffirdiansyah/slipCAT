@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Edit Payroll [ {{ $payroll->kodePayroll }} ]</h2>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Whoops!</strong> Ada beberapa masalah dengan input Anda.<br><br>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('payrolls.update', $payroll->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="row">
        @php
            $fields = [
                'kmAktual' => 'KM Aktual',
                'rit' => 'RIT',
                'jmlSpbu' => 'Jumlah SPBU',
                'kl' => 'KL',
                'upahTetap' => 'Upah Tetap',
                'tunjanganJabatan' => 'Tunjangan Jabatan',
                'lembur' => 'Lembur',
                'tunjanganPulsa' => 'Tunjangan Pulsa',
                'performasi' => 'Performasi',
                'insentif3' => 'Insentif > 3 Tahun',
                'insentif' => 'Insentif',
                'pba' => 'PBA',
                'tunjanganVariable' => 'Tunjangan Variable',
                'ritase' => 'Ritase',
                'tunjangan' => 'Tunjangan',
                'tunjanganMakan' => 'TunjanganMakan',
                'tunjanganDaerh' => 'TunjanganDaerah',
                'potAdmin' => 'Potongan Admin',
                'potHariKerja' => 'Potongan Hari Kerja',
                'potKeterlambatan' => 'Potongan Keterlambatan',
                'potPinjaman' => 'Potongan Pinjaman',
                'potPph21' => 'Potongan PPH 21',
            ];
        @endphp

        @foreach ($fields as $name => $label)
            <div class="col-md-4">
                <div class="form-group">
                    <label><strong>{{ $label }}:</strong></label>
                    <input type="text" name="{{ $name }}" class="form-control" value="{{ old($name, $payroll->$name) }}">
                </div>
            </div>
        @endforeach

        <div class="col-12 text-end mt-3">
            <a class="btn btn-secondary" href="{{ route('payrolls.index') }}"><i class="fa fa-arrow-left"></i> Batal</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
        </div>
    </div>
</form>
@endsection
