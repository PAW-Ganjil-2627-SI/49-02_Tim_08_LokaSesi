@extends('layouts.app')

@section('title', 'Data Peserta')

@section('content')

@php $isAdmin = Auth::user()?->role === 'admin'; @endphp

<div class="page-header">
    <h2>{{ $isAdmin ? 'Data Peserta Event' : 'Biodata Saya' }}</h2>

    @if($isAdmin || $data->isEmpty())
        <a href="{{ route('peserta.create') }}" class="btn btn-primary">+ Tambah Data</a>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Instansi / Kampus</th>
                <th>No. Kontak</th>
                <th>Email</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->nim }}</td>
                    <td>{{ $p->instansi }}</td>
                    <td>{{ $p->no_kontak }}</td>
                    <td>{{ $p->email }}</td>
                    <td class="text-end">
                        @if($isAdmin)
                            <a href="{{ route('peserta.edit', $p->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('peserta.destroy', $p->id) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus data peserta ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        @else
                            <a href="{{ route('peserta.edit_saya') }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('peserta.hapus_saya') }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus biodata kamu? Kamu perlu mengisinya lagi sebelum bisa membeli tiket.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        {{ $isAdmin ? 'Belum ada data peserta.' : 'Kamu belum mengisi biodata. Klik "+ Tambah Data" untuk mengisinya.' }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection