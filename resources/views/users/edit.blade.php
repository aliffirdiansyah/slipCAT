@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-lg-12 margin-tb">
        <div class="pull-left">
            <h2>Edit Data Pengguna</h2>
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

<form method="POST" action="{{ route('users.update', $user->id) }}">
    @csrf
    @method('PUT')
    @canany(['admin-akses', 'all-akses'])
            <div class="row g-3">
               <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>ID Karyawan:</strong>
                <input type="text" name="idKaryawan" placeholder="Id Karyawan" class="form-control" value="{{ $user->idKaryawan }}">
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Nama Lengkap:</strong>
                <input type="text" name="name" placeholder="Nama Lengkap" class="form-control" value="{{ $user->name }}">
            </div>
        </div>
         <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Jabatan:</strong>
                <select name="jabatan" id="jabatan" class="form-control">
                    <option value="">Pilih Jabatan</option>
                    <option value="Admin" {{ $user->jabatan == 'Admin' ? 'selected' : '' }}>Admin</option>
                    <option value="AMT 1" {{ $user->jabatan == 'AMT 1' ? 'selected' : '' }}>AMT 1</option>
                    <option value="AMT 2" {{ $user->jabatan == 'AMT 2' ? 'selected' : '' }}>AMT 2</option>
                </select>
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Daerah/Lokasi:</strong>
                <input type="text" name="daerah" placeholder="Daerah/Lokasi" class="form-control" value="{{ $user->daerah }}">
            </div>
        </div>
        <div class="col-xs-12 col-sm-12 col-md-12">
            <div class="form-group">
                <strong>Password:</strong>
                <input type="password" name="password" placeholder="Gunakan Nomer KTP Untuk Password Akun Anda " class="form-control">
            </div>
        </div>

        @can('all-akses')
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
        @endcan
        <div class="col-xs-12 col-sm-12 col-md-12 text-start">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                        <a class="btn btn-primary" href="{{ route('users.index') }}"><i class="fa fa-arrow-left"></i> Kembali</a>

        </div>
    </div>
    @endcanany
</form>
@endsection
