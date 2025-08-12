@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="container py-4">
        <div class="card shadow border-0 mb-4">
            <div class="card-body d-flex align-items-center">
                <div class="me-3">
                    <i class="fa-solid fa-user-circle fa-8x text-disabled"></i>
                </div>
                <div>
                    <h5 class="mb-1 fw-bold text-dark">{{ auth()->user()->name }}</h5>
                    <p class="mb-1 text-muted">
                        <i class="fa-solid fa-id-badge me-1"></i> ID Karyawan: <span
                            class="fw-medium">{{ auth()->user()->idKaryawan }}</span>
                    </p>
                    <p class="mb-1 text-muted">
                        <i class="fa-solid fa-location-dot me-1"></i> Daerah/Lokasi: <span
                            class="fw-medium">{{ auth()->user()->daerah }}</span>
                    </p>
                    <p class="mb-0">
                        <i class="fa-solid fa-briefcase me-1"></i> Jabatan:
                        <span class="badge rounded-pill bg-primary">{{ auth()->user()->jabatan }}</span>
                    </p>
                </div>
            </div>
        </div>


        <div class="card border-0 shadow mb-5">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0 fw-bold text-primary text-center">Daftar Slip Gaji</h5>
            </div>
            <div class="card-body">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                    @foreach ($slips as $key => $slip)
                        @php
                            $createdAt = \Carbon\Carbon::parse($slip->periode);
                            $bulanIni = $createdAt->translatedFormat('d F');
                            $bulanDepan = $createdAt->copy()->addMonth()->addDay()->translatedFormat('d F Y');
                        @endphp

                        <div class="col">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body text-center">
                                    <h6 class="card-subtitle mb-2 text-muted">Slip #{{ $slips->firstItem() + $key }}</h6>
                                    <p class="card-subtitle"><strong>Payroll Cut Off:</strong></p>
                                    <h5 class="card-title mb-2"><strong>{{ $bulanIni }} - {{ $bulanDepan }}</strong>
                                    </h5>
                                    <p class="card-text"><strong>Kode:</strong> {{ $slip->kodePayroll }}</p>
                                    <a href="{{ route('slip.generate', $slip->id) }}" class="btn btn-outline-success">
                                        <i class="fa-solid fa-download me-1"></i> Download Slip Gaji
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
            @if ($slips->hasPages())
                <div class="card-footer bg-white border-top d-flex justify-content-center">
                    {!! $slips->links('pagination::bootstrap-5') !!}
                </div>
            @endif
        </div>

    </div>
@endsection
