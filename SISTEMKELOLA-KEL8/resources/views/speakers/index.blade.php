@extends('layouts.app')

@section('title', 'Speaker')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/css-event/stylingButton.css') }}">
@endpush

@section('content')

<div class="event-list-page">

    <div class="el-header">
        <div>
            <h1>Daftar Speaker</h1>
            <p>Kenali para pembicara yang mengisi event dan workshop.</p>
        </div>

        @if(Auth::user()?->role === 'admin')
            <a href="{{ route('speakers.create') }}" class="ef-btn ef-btn-primary">+ Tambah Speaker</a>
        @endif
    </div>

    @if(session('success'))
        <div class="el-flash">{{ session('success') }}</div>
    @endif

    @if($speakers->count())
        <div class="el-grid">
            @foreach($speakers as $s)
                <div class="el-card">

                    <div class="el-banner">
                        <span class="el-badge">{{ $s->keahlian }}</span>
                    </div>

                    <div class="el-body">
                        <h3>{{ $s->nama }}</h3>
                        <p class="el-desc">{{ $s->institusi }}</p>

                        @if($s->portofolio)
                            <a href="{{ $s->portofolio }}" target="_blank" rel="noopener"
                               class="ef-btn ef-btn-secondary" style="margin-top:auto;">Lihat Portofolio →</a>
                        @endif
                    </div>

                    @if(Auth::user()?->role === 'admin')
                        <div class="el-actions">
                            <a href="{{ route('speakers.edit', $s) }}" class="ef-btn ef-btn-secondary">Edit</a>

                            <form action="{{ route('speakers.destroy', $s) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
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
        <div class="el-empty">
            Belum ada data pembicara.
            @if(Auth::user()?->role === 'admin')
                Klik "+ Tambah Speaker" untuk menambahkan yang pertama.
            @endif
        </div>
    @endif

</div>
@endsection