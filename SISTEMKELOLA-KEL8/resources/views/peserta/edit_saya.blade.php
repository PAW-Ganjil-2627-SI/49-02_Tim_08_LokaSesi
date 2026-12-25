@extends('layouts.app')

@section('title', 'Edit Biodata')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')
<div class="event-form-page">

    <div class="ef-header">
        <h1>Edit Biodata</h1>
        <p>Perbarui data dirimu sebagai peserta event.</p>
    </div>

    <div class="ef-card">
        <form action="{{ route('peserta.update_saya') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="ef-group">
                <label for="nama">Nama <span class="ef-req">*</span></label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $peserta->nama) }}" required>
            </div>

            <div class="ef-group">
                <label for="nim">NIM <span class="ef-req">*</span></label>
                <input type="text" name="nim" id="nim" value="{{ old('nim', $peserta->nim) }}" required>
            </div>

            <div class="ef-group">
                <label for="instansi">Instansi / Kampus <span class="ef-req">*</span></label>
                <input type="text" name="instansi" id="instansi" value="{{ old('instansi', $peserta->instansi) }}" required>
            </div>

            <div class="ef-row">
                <div class="ef-group">
                    <label for="no_kontak">No. Kontak <span class="ef-req">*</span></label>
                    <input type="text" name="no_kontak" id="no_kontak" value="{{ old('no_kontak', $peserta->no_kontak) }}" required>
                </div>

                <div class="ef-group">
                    <label for="email">Email <span class="ef-req">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $peserta->email) }}" required>
                </div>
            </div>

            <div class="ef-actions">
                <a href="{{ route('peserta.index') }}" class="ef-btn ef-btn-secondary">Kembali</a>
                <button type="submit" class="ef-btn ef-btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</div>
@endsection