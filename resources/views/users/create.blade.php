@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Tambah User Baru</h2>
        </div>
        <div class="pull-right">
        </div>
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

<form method="POST" action="{{ route('users.store') }}" autocomplete="off">
    @csrf
    <div class="row g-3">
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Id Karyawan:</strong>
                <input type="text" name="idKaryawan" class="form-control" placeholder="ID Karyawan" readonly onfocus="this.removeAttribute('readonly');">
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Nama Lengkap:</strong>
                <input type="text" name="name" placeholder="Nama Lengkap" class="form-control">
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Jabatan:</strong>
                <select name="jabatan" id="jabatan" class="form-control">
                    <option value="">Pilih Jabatan</option>
                    <option value="Admin">Admin</option>
                    <option value="AMT 1">AMT 1</option>
                    <option value="AMT 2">AMT 2</option>
                </select>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Daerah:</strong>
                <input type="text" name="daerah" placeholder="Daerah/Lokasi" class="form-control">
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Password:</strong>
                <input type="password" name="password" placeholder="Password" class="form-control">
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Role:</strong>
                <select name="roles[]" class="form-control" multiple="multiple">
                    @foreach ($roles as $value => $label)
                        @if(Auth::user()->hasRole('DEVELOPER') || $label !== 'DEVELOPER')
                            <option value="{{ $value }}" {{ isset($userRole[$value]) ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12 text-start">
            <button type="submit" class="btn btn-success mt-2 mb-3"><i class="fa-solid fa-floppy-disk"></i> Simpan Data</button>
            <a class="btn btn-danger mb-2" href="{{ route('users.index') }}"><i class="fa fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
</form>

@endsection
