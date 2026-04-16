@extends('layouts.app')
@section('title', 'Data Mahasiswa')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-semibold">Data Mahasiswa</h6>
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mahasiswa
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="input-group" style="max-width: 320px;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama / NIM..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
                @if(request('search'))
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-x"></i></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Jurusan</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswa as $item)
                    <tr>
                        <td>{{ $mahasiswa->firstItem() + $loop->index }}</td>
                        <td><code>{{ $item->nim }}</code></td>
                        <td>{{ $item->nama }}</td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                {{ $item->jurusan->nama_jurusan ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('mahasiswa.edit', $item) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('mahasiswa.destroy', $item) }}" class="d-inline"
                                onsubmit="return confirm('Hapus mahasiswa ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data mahasiswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $mahasiswa->links() }}
    </div>
</div>
@endsection
