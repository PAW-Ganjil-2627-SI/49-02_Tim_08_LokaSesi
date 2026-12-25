@extends('layouts.app')

@section('title', $peserta ? 'Edit Data Peserta' : 'Isi Data Peserta')

@section('content')

<div class="page-header">
    <h2>{{ $peserta ? 'Edit Data Peserta' : 'Isi Data Diri Peserta' }}</h2>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ $peserta ? route('peserta.update', $peserta->id) : route('peserta.store') }}" method="post">
                    @csrf
                    @if ($peserta)
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama lengkap</label>
                        <input type="text" id="nama" name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $peserta->nama ?? '') }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label">ID Mahasiswa/NIM</label>
                        <input type="text" id="nim" name="nim"
                               class="form-control @error('nim') is-invalid @enderror"
                               value="{{ old('nim', $peserta->nim ?? '') }}" required>
                        @error('nim') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="instansi" class="form-label">Asal instansi / kampus</label>
                        <input type="text" id="instansi" name="instansi"
                               class="form-control @error('instansi') is-invalid @enderror"
                               value="{{ old('instansi', $peserta->instansi ?? '') }}" required>
                        @error('instansi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="no_kontak" class="form-label">Nomor kontak</label>
                        <input type="text" id="no_kontak" name="no_kontak"
                               class="form-control @error('no_kontak') is-invalid @enderror"
                               value="{{ old('no_kontak', $peserta->no_kontak ?? '') }}" required>
                        @error('no_kontak') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label">Email aktif</label>
                        <input type="email" id="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $peserta->email ?? '') }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">{{ $peserta ? 'Update' : 'Simpan' }}</button>
                    <a href="{{ route('peserta.index') }}" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection