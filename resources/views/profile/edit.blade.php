@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
    </div>
</div>

@if (count($errors) > 0)
    <div class="alert alert-danger">
      <strong>Whoops!</strong> There were some problems with your input.<br><br>
      <ul>
         @foreach ($errors->all() as $error)
           <li>{{ $error }}</li>
         @endforeach
      </ul>
    </div>
@endif

<div class="card">
    <div class="card-header bg-white border-bottom">
        <h5 class="mb-0 fw-bold text-primary text-center">Ubah Data Anda</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('profile.update', $user->id) }}">
    @csrf
    @method('PUT')
    @php
    $readonly = '';
    if (in_array($user->jabatan, ['AMT', 'AMT 1', 'AMT 2'])) {
        $readonly = 'readonly';
    }
@endphp

    <div class="row g-3">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Nama Lengkap:</strong>
                <input type="text" name="name" placeholder="Nama Lengkap" class="form-control" value="{{ $user->name }}">
            </div>
        </div>
         <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Jabatan:</strong>
                <input type="text" name="jabatan" placeholder="Jabatan" class="form-control" value="{{ $user->jabatan }}" {{ $readonly }}>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Daerah:</strong>
                <input type="text" name="daerah" placeholder="Daerah" class="form-control" value="{{ $user->daerah }}" {{ $readonly }}>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Password:</strong>
                <input type="text" name="password" placeholder="Gunakan Nomer KTP Untuk Password Akun Anda " class="form-control">
            </div>
        </div>
                      @foreach ($userRole as $value => $label)
                    <input type="hidden" name="roles[]" value="{{ $value }}">
                @endforeach
        <div class="col-xs-12 col-sm-12 col-md-12 text-end">
            <button type="submit" class="btn btn-success"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
        </div>
    </div>
</form>
    </div>
</div>
@endsection
