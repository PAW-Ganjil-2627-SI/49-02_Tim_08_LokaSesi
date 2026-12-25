@extends('layouts.app')

@section('title', 'Master Event')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')

<div class="event-list-page">

    <div class="el-header">
        <div>
            <h1>Daftar Event</h1>
            <p>Pilih event atau workshop yang ingin kamu ikuti.</p>
        </div>

        @if(Auth::user()?->role === 'admin')
            <a href="{{ route('events.create') }}" class="ef-btn ef-btn-primary">+ Tambah Event</a>
        @endif
    </div>

    @if(session('success'))
        <div class="el-flash">{{ session('success') }}</div>
    @endif

    @if($events->count())
        <div class="el-grid" id="event-list">

            @foreach($events as $event)
                <div class="el-card">

                    <div class="el-banner">
                        <span class="el-badge">{{ $event->kategori }}</span>
                    </div>

                    <div class="el-body">
                        <h3>{{ $event->judul_event }}</h3>

                        <p class="el-desc">{{ \Illuminate\Support\Str::limit($event->deskripsi, 110) }}</p>

                        <div class="el-meta">
                            <span>⏱ {{ $event->durasi_sesi }} menit</span>
                        </div>

                        <details class="el-detail">
                            <summary>Lihat silabus</summary>
                            <p>{{ $event->silabus }}</p>
                        </details>

                        @unless(Auth::user()?->role === 'admin')
                            <a href="{{ route('events.show', $event) }}" class="ef-btn ef-btn-primary" style="margin-top:14px;">
                                Lihat Detail &amp; Tiket
                            </a>
                        @endunless
                    </div>

                    @if(Auth::user()?->role === 'admin')
                        <div class="el-actions">
                            <a href="{{ route('events.edit', $event) }}" class="ef-btn ef-btn-secondary">Edit</a>

                            <form action="{{ route('events.destroy', $event) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus event ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ef-btn el-btn-danger">Hapus</button>
                            </form>
                        </div>
                    @endif

                </div>
            @endforeach

        </div>
    @else
        <div class="el-empty">Belum ada event yang tersedia.</div>
    @endif

</div>
@endsection