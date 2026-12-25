@extends('layouts.app')

@section('title', 'Tambah Event')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')

<div class="event-form-page">

    <div class="ef-header">
        <h1>Tambah Event</h1>
        <p>Isi data event atau workshop yang akan dibuat.</p>
    </div>

    <div class="ef-card">

        @if($errors->any())
            <ul class="ef-alert">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('events.store') }}" method="POST">
            @csrf

            <div class="ef-group">
                <label for="judul_event">Judul Event <span class="ef-req">*</span></label>
                <input type="text" name="judul_event" id="judul_event" maxlength="100"
                       value="{{ old('judul_event') }}"
                       placeholder="Contoh: Workshop Laravel untuk Pemula" required>
                <small>Maksimal 100 karakter.</small>
            </div>

            <div class="ef-group">
                <label for="deskripsi">Deskripsi <span class="ef-req">*</span></label>
                <textarea name="deskripsi" id="deskripsi" rows="3" maxlength="180"
                          placeholder="Jelaskan singkat tentang event ini" required>{{ old('deskripsi') }}</textarea>
                <small>Maksimal 180 karakter.</small>
            </div>

            <div class="ef-row">
                <div class="ef-group">
                    <label for="kategori">Kategori <span class="ef-req">*</span></label>
                    <select name="kategori" id="kategori" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Teknologi" @selected(old('kategori') == 'Teknologi')>Teknologi</option>
                        <option value="Bisnis" @selected(old('kategori') == 'Bisnis')>Bisnis</option>
                    </select>
                </div>

                <div class="ef-group">
                    <label for="durasi_sesi">Durasi Sesi (menit) <span class="ef-req">*</span></label>
                    <input type="number" name="durasi_sesi" id="durasi_sesi" min="1"
                           value="{{ old('durasi_sesi') }}" placeholder="90" required>
                </div>
            </div>

            <div class="ef-row">
                <div class="ef-group">
                    <label for="tanggal_mulai">Tanggal Mulai <span class="ef-req">*</span></label>
                    <input type="date" name="tanggal_mulai" id="tanggal_mulai"
                           value="{{ old('tanggal_mulai') }}" required>
                </div>

                <div class="ef-group">
                    <label for="tanggal_selesai">Tanggal Selesai</label>
                    <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                           value="{{ old('tanggal_selesai') }}">
                    <small>Kosongkan jika acara hanya satu hari.</small>
                </div>
            </div>

            <div class="ef-row">
                <div class="ef-group">
                    <label for="waktu_mulai">Waktu Mulai (WIB) <span class="ef-req">*</span></label>
                    <input type="time" name="waktu_mulai" id="waktu_mulai"
                           value="{{ old('waktu_mulai') }}" required>
                </div>

                <div class="ef-group">
                    <label for="tempat">Tempat <span class="ef-req">*</span></label>
                    <input type="text" name="tempat" id="tempat" maxlength="100"
                           value="{{ old('tempat') }}"
                           placeholder="Contoh: Grand Ballroom, Gedung Fakultas" required>
                </div>
            </div>

            <div class="ef-group">
                <label for="alamat">Alamat <span class="ef-req">*</span></label>
                <input type="text" name="alamat" id="alamat" maxlength="200"
                       value="{{ old('alamat') }}"
                       placeholder="Contoh: Telkom University, Bandung" required>
            </div>

            <div class="ef-group">
                <label for="silabus">Silabus <span class="ef-req">*</span></label>
                <textarea name="silabus" id="silabus" rows="4"
                          placeholder="Tuliskan materi per sesi" required>{{ old('silabus') }}</textarea>
            </div>

            <div class="ef-actions">
                <a href="{{ route('events.index') }}" class="ef-btn ef-btn-secondary">Kembali</a>
                <button type="submit" class="ef-btn ef-btn-primary">Simpan Event</button>
            </div>

        </form>
    </div>

</div>
@endsection
