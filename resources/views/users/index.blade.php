@extends('layouts.app')

@section('content')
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

        .btn-sm {
            margin: 2px 0;
        }

        .badge {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }

        @media (max-width: 768px) {

            table.table th,
            table.table td {
                font-size: 0.75rem;
                padding: 0.4rem;
            }

            .btn-sm {
                font-size: 0.75rem;
                padding: 0.3rem 0.5rem;
            }
        }
    </style>

    <div class="d-flex flex-wrap gap-2 mb-3">
        @canany(['all-akses', 'admin-akses'])
            <a href="{{ route('users.create') }}" class="btn btn-success">
                <i class="fa fa-plus"></i> Tambah User Baru
            </a>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalImport">
                <i class="fa-solid fa-file-import"></i> Import User Baru
            </button>
        @endcanany
    </div>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('users.index') }}" class="mb-3">
        <div class="row g-2">
            <div class="col-md-6">
                <input type="text" name="keyword" class="form-control" placeholder="Cari Nama / ID Karyawan"
                    value="{{ request('keyword') }}">
            </div>
            <div class="col-md-3">
                <select name="jabatan" class="form-select">
                    <option value="">-- Pilih Jabatan --</option>
                    @foreach ($jabatanList as $e)
                        <option value="{{ $e }}">{{ $e }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="daerah" class="form-select">
                    <option value="">-- Pilih Daerah --</option>
                    @foreach ($daerahList as $d)
                        <option value="{{ $d }}">{{ $d }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-12 text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-filter"></i> Filter
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="fa fa-rotate-left"></i> Reset
                </a>
            </div>
        </div>
    </form>



    {{-- Modal Import --}}
    <div class="modal fade" id="modalImport" tabindex="-1" aria-labelledby="modalImportLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalImportLabel">Import Data User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="file" name="file" class="form-control mb-2" required>
                        <button class="btn btn-success" type="submit">Import</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Alert Success --}}
    @if (session('success'))
        <div class="alert alert-success" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive-wrapper">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>ID Karyawan</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Daerah</th>
                    <th width="240px">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data as $key => $user)
                    <tr>
                        <td>{{ ++$i }}</td>
                        <td>{{ $user->idKaryawan }}</td>
                        <td>{{ $user->name }}</td>
                        <td>
                            <span class="badge bg-success">{{ $user->jabatan }}</span>
                        </td>
                        <td>{{ $user->daerah }}</td>
                        <td>

                            @php
                                $targetIsDev = $user->hasRole('DEVELOPER');
                                $loginIsAdmin = auth()->user()->hasRole('Admin');
                            @endphp
                            @canany(['admin-akses', 'all-akses'])
                                <div class="d-flex flex-wrap gap-1 justify-content-center">
                                    @if (!($targetIsDev && $loginIsAdmin))
                                        <a class="btn btn-primary" href="{{ route('users.edit', $user->id) }}">
                                            <i class="fa-solid fa-pen-to-square"></i> Edit
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('users.destroy', $user->id) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus user ini?')" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        @if (!($targetIsDev && $loginIsAdmin))
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fa-solid fa-trash"></i> Hapus
                                            </button>
                                        @endif
                                    </form>
                                </div>
                            @endcanany
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {!! $data->links('pagination::bootstrap-5') !!}
    </div>

    <div class="card shadow-sm p-3 mt-5">
        <h1>Audit Data User</h1>
        <div class="col">
            <form method="GET" action="{{ route('users.index') }}" class="mb-3">
                <input type="text" name="user" class="form-control" placeholder="Cari Nama / ID Karyawan"
                    value="{{ request('user') }}">
            </form>
            </div>
        <div class="table-responsive-wrapper">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>User/Admin</th>
                        <th>Akun</th>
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
                            <td>
                                {{ $log->auditable->name ?? 'Tidak ditemukan' }}
                                (ID Karyawan: {{ $log->auditable->idKaryawan ?? '-' }})
                            </td>
                            <td>{{ ucfirst($log->event) }}</td>
                            <td>
                                @if (!empty($log->old_values))
                                    <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                        data-bs-target="#oldValuesModal{{ $log->id }}">
                                        Lihat Data Lama
                                    </button>

                                    <div class="modal fade" id="oldValuesModal{{ $log->id }}" tabindex="-1"
                                        aria-labelledby="oldValuesModalLabel{{ $log->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Data Lama</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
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
                                            <form method="POST" action="{{ route('users.restore', $log->auditable_id) }}"
                                                style="display:inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-success">
                                                    <i class="fa-solid fa-rotate-left"></i> Pulihkan Data
                                                </button>
                                            </form>

                                                                           {{-- Tombol Hapus Permanen --}}
                                        <form method="POST" action="{{ route('users.forceDelete', $log->auditable_id) }}"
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
