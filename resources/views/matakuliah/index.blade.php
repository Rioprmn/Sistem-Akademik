@extends('layouts.app')
@section('title', 'Data Matakuliah')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-semibold">Data Matakuliah</h6>
        <a href="{{ route('matakuliah.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Matakuliah
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="input-group" style="max-width: 320px;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari matakuliah..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
                @if(request('search'))
                    <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-x"></i></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Nama Matakuliah</th>
                        <th width="80">SKS</th>
                        <th>Jurusan</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matakuliah as $item)
                    <tr>
                        <td>{{ $matakuliah->firstItem() + $loop->index }}</td>
                        <td>{{ $item->nama_matakuliah }}</td>
                        <td><span class="badge bg-info text-dark">{{ $item->sks }} SKS</span></td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary">
                                {{ $item->jurusan->nama_jurusan ?? '-' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('matakuliah.edit', $item) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('matakuliah.destroy', $item) }}" class="d-inline"
                                onsubmit="return confirm('Hapus matakuliah ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data matakuliah.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $matakuliah->links() }}
    </div>
</div>
@endsection
