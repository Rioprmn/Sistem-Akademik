@extends('layouts.app')
@section('title', 'Data Jurusan')

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
        <h6 class="mb-0 fw-semibold">Data Jurusan</h6>
        <a href="{{ route('jurusan.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Jurusan
        </a>
    </div>
    <div class="card-body">
        <form method="GET" class="mb-3">
            <div class="input-group" style="max-width: 320px;">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari jurusan..." value="{{ request('search') }}">
                <button class="btn btn-outline-secondary btn-sm"><i class="bi bi-search"></i></button>
                @if(request('search'))
                    <a href="{{ route('jurusan.index') }}" class="btn btn-outline-danger btn-sm"><i class="bi bi-x"></i></a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Nama Jurusan</th>
                        <th width="120">Akreditasi</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurusan as $item)
                    <tr>
                        <td>{{ $jurusan->firstItem() + $loop->index }}</td>
                        <td>{{ $item->nama_jurusan }}</td>
                        <td>
                            <span class="badge bg-{{ $item->akreditasi === 'A' ? 'success' : ($item->akreditasi === 'B' ? 'warning' : 'secondary') }}">
                                {{ $item->akreditasi }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('jurusan.edit', $item) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST" action="{{ route('jurusan.destroy', $item) }}" class="d-inline"
                                onsubmit="return confirm('Hapus jurusan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data jurusan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $jurusan->links() }}
    </div>
</div>
@endsection
