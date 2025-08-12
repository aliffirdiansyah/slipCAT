@extends('layouts.app')

<style>
    .table-responsive-wrapper {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        margin-top: 1rem;
    }

    table.table {
        white-space: nowrap;
        font-size: 0.875rem;
        vertical-align: middle;
    }

    table.table th,
    table.table td {
        min-width: 100px;
        padding: 0.5rem 0.75rem;
        text-align: center;
    }

    table.table td {
        line-height: 1.4;
    }

    .table td:nth-child(2),
    .table th:nth-child(2) {
        min-width: 160px;
    }

    .table th:last-child,
    .table td:last-child {
        min-width: 280px;
    }

    .btn-sm {
        margin: 2px 0;
    }

    @media (max-width: 768px) {

        .table th,
        .table td {
            font-size: 0.75rem;
            padding: 0.4rem;
        }

        .btn-sm {
            font-size: 0.75rem;
            padding: 0.3rem 0.5rem;
        }

        .table th:last-child,
        .table td:last-child {
            min-width: 350px;
        }
    }
</style>

@section('content')
    <div class="card shadow-sm p-4 mb-4">
        {{-- Form Download ZIP --}}
        <form action="{{ route('payrolls.downloadZip') }}" method="GET" class="row g-3 align-items-end mb-4">
            <div class="col-md-4">
                <h5 class="fw-bold"><i class="fa-solid fa-file-zipper"></i> Download per Daerah (.ZIP)</h5>
                <label class="form-label">Daerah</label>
                <select name="daerah" class="form-select" required>
                    <option value="">-- Pilih Daerah --</option>
                    @foreach ($daerahList as $d)
                        <option value="{{ $d }}">{{ $d }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Bulan Slip Gaji</label>
                <input type="month" name="tanggal" value="{{ request('tanggal') }}" class="form-control" required>
            </div>

            <div class="col-md-2 d-grid">
                <label class="form-label invisible">Download</label>
                <button type="submit" class="btn btn-success">
                    <i class="fa-solid fa-download me-1"></i> Download ZIP
                </button>
            </div>
        </form>

        <hr>

        {{-- Form Filter --}}
        <form action="{{ route('payrolls.index') }}" method="GET" id="filterForm" class="row g-3 align-items-end">
            <div class="col-md-3">
                <h5 class="fw-bold"><i class="fa-solid fa-filter"></i> Filter Data</h5>
                <label class="form-label">Filter per Bulan</label>
                <input type="month" name="tanggal" value="{{ request('tanggal') }}" class="form-control"
                    onchange="this.form.submit()">
            </div>
            <div class="col-md-3">
                <label class="form-label">Cari ID Karyawan/Nama</label>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="Cari ID/Nama Karyawan">
            </div>
            <div class="col-md-3">
                <label class="form-label">Filter per Daerah</label>
                <select name="daerah" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Pilih Daerah --</option>
                    @foreach ($daerahList as $d)
                        <option value="{{ $d }}" {{ request('daerah') == $d ? 'selected' : '' }}>
                            {{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-grid">
                @canany(['admin-akses', 'demo-akses'])
                    <label class="form-label invisible">Import</label>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalImport">
                        <i class="fa-solid fa-file-import me-1"></i> Import Data
                    </button>
                @endcanany
            </div>
        </form>
    </div>


    <!-- Modal Import -->
    <div class="modal fade" id="modalImport" tabindex="-1" aria-labelledby="modalImportLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalImportLabel">Import Data Gaji</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('payrolls.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="file" class="form-control mb-2" required>
                        <button class="btn btn-success" type="submit">Import</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @session('success')
        <div class="alert alert-success mt-3">{{ $value }}</div>
    @endsession

    <div class="card shadow-sm p-3">
        <div class="table-responsive-wrapper">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Periode</th>
                        <th>Kode Karyawan</th>
                        <th>Nama Karyawan</th>
                        <th>Daerah</th>
                        <th>Kode Payroll</th>
                        <th>KM Aktual</th>
                        <th>RIT</th>
                        <th>Jumlah SPBU</th>
                        <th>KL</th>
                        <th>Upah Tetap</th>
                        <th>Tunjangan Jabatan</th>
                        <th>Tunjangan Pulsa</th>
                        <th>Performasi</th>
                        <th>Insentif Di Atas 3 Tahun</th>
                        <th>Insentif</th>
                        <th>PBA</th>
                        <th>Tunjangan Variable</th>
                        <th>Ritase</th>
                        <th>Tunjangan</th>
                        <th>Tunjangan Makan</th>
                        <th>Tunjangan Daerah</th>
                        <th>Potongan Admin</th>
                        <th>Potongan Hari Kerja</th>
                        <th>Potongan Keterlambatan</th>
                        <th>Potongan Pinjaman</th>
                        <th>Potongan PPH 21</th>
                        <th>Potongan BPJS/Jamsostek</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payrolls as $payroll)
                        @php
                            $createdAt = \Carbon\Carbon::parse($payroll->periode);
                            $bulanIni = $createdAt->translatedFormat('d F');
                            $bulanDepan = $createdAt->copy()->addMonth()->addDay()->translatedFormat('d F Y');
                            $potBpjs_Jamsostek = $payroll->upahTetap * 0.04;
                        @endphp
                        <tr>
                            <td>{{ ++$i }}</td>
                            <td>{{ $bulanIni }} - {{ $bulanDepan }}</td>
                            <td>{{ $payroll->user->idKaryawan }}</td>
                            <td>{{ $payroll->user->name }}</td>
                            <td>{{ $payroll->user->daerah }}</td>
                            <td>{{ $payroll->kodePayroll }}</td>
                            <td>{{ $payroll->kmAktual }}</td>
                            <td>{{ $payroll->rit }}</td>
                            <td>{{ $payroll->jmlSpbu }}</td>
                            <td>{{ $payroll->kl }}</td>
                            <td>Rp {{ number_format($payroll->upahTetap, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->tunjanganJabatan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->tunjanganPulsa, 0, ',', '.') }}</td>
                            <td>{{ $payroll->performasi ?? 0 }}</td>
                            <td>Rp {{ number_format($payroll->insentif3, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->insentif, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->pba, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->tunjanganVariable, 0, ',', '.') }}</td>
                            <td>{{ $payroll->ritase ?? 0 }}</td>
                            <td>Rp {{ number_format($payroll->tunjangan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->tunjanganMakan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->tunjanganDaerah, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->potAdmin, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->potHariKerja, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->potKeterlambatan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->potPinjaman, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($payroll->potPph21, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($potBpjs_Jamsostek, 0, ',', '.') }}</td>
                            <td>
                                <form action="{{ route('payrolls.destroy', $payroll->id) }}" method="POST">
                                    @can('admin-akses')
                                        <a class="btn btn-warning" href="{{ route('payrolls.preview', $payroll->id) }}"
                                            target="_blank">
                                            <i class="fa-solid fa-eye"></i> Preview
                                        </a>
                                        <a class="btn btn-primary" href="{{ route('payrolls.edit', $payroll->id) }}">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>
                                    @endcan
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {!! $payrolls->links('pagination::bootstrap-5') !!}
        </div>
    </div>

    <div class="card shadow-sm p-3 mt-5">
        <h1>Audit Data Payroll</h1>
        <div class="col">
            <form method="GET" action="{{ route('payrolls.index') }}" class="mb-3">
                <input type="text" name="payroll" class="form-control" placeholder="Cari kode payroll/nama karyawan"
                    value="{{ request('payroll') }}">
            </form>
            </div>
        <div class="table-responsive-wrapper">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Nama Admin</th>
                        <th>ID Payroll</th>
                        <th>Nama AMT</th>
                        <th>Event</th>
                        <th>Data Lama</th>
                        <th>Data Baru</th>
                        <th>Waktu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td>{{ $log->user->name ?? 'System' }}</td>
                            <td>{{ $log->auditable->kodePayroll ?? 'Tidak ditemukan' }}</td>
                            <td>{{ $log->auditable->user->name ?? 'Tidak ditemukan' }}</td>
                            <td>{{ ucfirst($log->event) }}</td>
                            <td>
                                @if (!empty($log->old_values))
                                    <!-- Tombol untuk membuka modal -->
                                    <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#oldValuesModal{{ $log->id }}">
                                        Lihat Data Lama
                                    </button>

                                    <!-- Modal -->
                                    <div class="modal fade" id="oldValuesModal{{ $log->id }}" tabindex="-1"
                                        aria-labelledby="oldValuesModalLabel{{ $log->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="oldValuesModalLabel{{ $log->id }}">
                                                        Data Lama</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <ul>
                                                        @foreach ($log->old_values as $field => $value)
                                                            <li><strong>{{ $field }}</strong> : {{ $value }}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <em>Tidak ada</em>
                                @endif
                            </td>

                            <td>
                                @if (!empty($log->new_values))
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#newValuesModal{{ $log->id }}">
                                        Lihat Data Baru
                                    </button>

                                    <div class="modal fade" id="newValuesModal{{ $log->id }}" tabindex="-1"
                                        aria-labelledby="newValuesModalLabel{{ $log->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Data Baru</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <ul>
                                                        @foreach ($log->new_values as $field => $value)
                                                            <li><strong>{{ $field }}</strong> : {{ $value }}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <em>Tidak ada</em>
                                @endif
                            </td>
                            <td>{{ $log->created_at }}</td>
                            <td>
                                @canany(['admin-akses', 'all-akses'])
                                    <div class="d-flex flex-wrap gap-1 justify-content-center">

                                        {{-- Tombol Restore hanya muncul kalau event adalah deleted atau edited --}}
                                        @if (in_array(strtolower($log->event), ['deleted']))
                                            <form method="POST" action="{{ route('payrolls.restore', $log->auditable_id) }}"
                                                style="display:inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success">
                                                    <i class="fa-solid fa-rotate-left"></i> Pulihkan Data
                                                </button>
                                            </form>

                                            {{-- Tombol Hapus Permanen --}}
                                            <form method="POST"
                                                action="{{ route('payrolls.forceDelete', $log->auditable_id) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus permanen user ini?')"
                                                style="display:inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fa-solid fa-trash"></i> Hapus Permanen
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endcanany
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {!! $logs->links('pagination::bootstrap-5') !!}
        </div>
    </div>
@endsection
