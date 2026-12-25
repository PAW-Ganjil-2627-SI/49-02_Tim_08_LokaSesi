@extends('layouts.app')

@section('title', 'Edit Speaker')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')

<div class="event-form-page">

    <div class="ef-header">
        <h1>Edit Speaker</h1>
        <p>Perbarui data narasumber di bawah ini.</p>
    </div>

    <div class="ef-card">
        <form method="POST" action="{{ route('speakers.update', $speaker) }}">
            @csrf
            @method('PUT')

            <div class="ef-group">
                <label for="event_id">Event</label>
                <select id="event_id" name="event_id">
                    <option value="">-- Pilih Event (Opsional) --</option>
                    @foreach($events as $ev)
                        <option value="{{ $ev->id }}" {{ (string) old('event_id', $speaker->event_id) === (string) $ev->id ? 'selected' : '' }}>
                            {{ $ev->judul_event }}
                        </option>
                    @endforeach
                </select>
                @error('event_id') <small style="color:#dc2626;">{{ $message }}</small> @enderror
            </div>

            <div class="ef-group">
                <label for="nama">Nama Lengkap Narasumber <span class="ef-req">*</span></label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $speaker->nama) }}" required>
            </div>

            <div class="ef-row">
                <div class="ef-group">
                    <label for="keahlian">Profil Keahlian <span class="ef-req">*</span></label>
                    <input type="text" id="keahlian" name="keahlian" value="{{ old('keahlian', $speaker->keahlian) }}" required>
                </div>
                <div class="ef-group">
                    <label for="institusi">Riwayat Institusi <span class="ef-req">*</span></label>
                    <input type="text" id="institusi" name="institusi" value="{{ old('institusi', $speaker->institusi) }}" required>
                </div>
            </div>

            <div class="ef-group">
                <label for="portofolio">Tautan Portofolio (URL)</label>
                <input type="url" id="portofolio" name="portofolio" value="{{ old('portofolio', $speaker->portofolio) }}" placeholder="https://example.com/portofolio">
            </div>

            <div class="ef-actions">
                <a href="{{ route('speakers.index') }}" class="ef-btn ef-btn-secondary">Batal</a>
                <button type="submit" class="ef-btn ef-btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>

</div>
@endsection