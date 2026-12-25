@extends('layouts.app')

@section('title', isset($tiket) ? 'Edit Tiket' : 'Tambah Tiket')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')

<div class="event-form-page">

    <div class="ef-header">
        <h1>{{ isset($tiket) ? 'Edit Tiket' : 'Tambah Tiket' }}</h1>
        <p>Atur event, tipe tiket, harga, kuota, dan fasilitas benefit.</p>
    </div>

    <div class="ef-card">
        <form action="{{ isset($tiket) ? route('tiket.update', $tiket->id_tiket) : route('tiket.store') }}" method="POST">
            @csrf
            @if(isset($tiket))
                @method('PUT')
            @endif

            @php
                $listEvent = $events ?? \App\Models\Event::orderBy('id', 'desc')->get();
                $selectedEvent = old('event_id', $tiket->event_id ?? '');
            @endphp

            <div class="ef-group">
                <label for="event_id">Event <span class="ef-req">*</span></label>
                <select name="event_id" id="event_id" required>
                    <option value="">-- Pilih Event --</option>
                    @foreach($listEvent as $ev)
                        <option value="{{ $ev->id }}" {{ (string) $selectedEvent === (string) $ev->id ? 'selected' : '' }}>
                            {{ $ev->judul_event }} ({{ $ev->tanggal_mulai }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="ef-group">
                <label for="tipe_tiket">Tipe Tiket <span class="ef-req">*</span></label>
                <input type="text" name="tipe_tiket" id="tipe_tiket" list="daftar-tipe"
                       value="{{ old('tipe_tiket', $tiket->tipe_tiket ?? '') }}"
                       placeholder="Contoh: Early Bird" required>
                <datalist id="daftar-tipe">
                    <option value="Early Bird">
                    <option value="Regular">
                    <option value="VIP">
                </datalist>
            </div>

            <div class="ef-row">
                <div class="ef-group">
                    <label for="harga">Harga (Rp) <span class="ef-req">*</span></label>
                    <input type="number" name="harga" id="harga" min="0"
                           value="{{ old('harga', $tiket->harga ?? '') }}"
                           placeholder="50000" required>
                </div>

                <div class="ef-group">
                    <label for="kuota">Kuota <span class="ef-req">*</span></label>
                    <input type="number" name="kuota" id="kuota" min="0"
                           value="{{ old('kuota', $tiket->kuota ?? '') }}"
                           placeholder="100" required>
                </div>
            </div>

            <div class="ef-group">
                <label for="benefit">Fasilitas Benefit <span class="ef-req">*</span></label>
                <textarea name="benefit" id="benefit" rows="4"
                          placeholder="Contoh: Sertifikat, snack, akses materi" required>{{ old('benefit', $tiket->benefit ?? '') }}</textarea>
            </div>

            <div class="ef-actions">
                <a href="{{ route('tiket.index') }}" class="ef-btn ef-btn-secondary">Kembali</a>
                <button type="submit" class="ef-btn ef-btn-primary">
                    {{ isset($tiket) ? 'Simpan Perubahan' : 'Simpan Tiket' }}
                </button>
            </div>
        </form>
    </div>

</div>
@endsection