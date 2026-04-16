@extends('layouts.app')
@section('title', 'Tambah Jurusan')

@section('content')
<div class="card" style="max-width: 540px;">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold">Tambah Jurusan</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('jurusan.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Jurusan <span class="text-danger">*</span></label>
                <input type="text" name="nama_jurusan" class="form-control @error('nama_jurusan') is-invalid @enderror"
                    value="{{ old('nama_jurusan') }}" placeholder="Contoh: Teknik Informatika">
                @error('nama_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label">Akreditasi <span class="text-danger">*</span></label>
                <select name="akreditasi" class="form-select @error('akreditasi') is-invalid @enderror">
                    <option value="">-- Pilih Akreditasi --</option>
                    @foreach(['A','B','C'] as $ak)
                        <option value="{{ $ak }}" {{ old('akreditasi') == $ak ? 'selected' : '' }}>{{ $ak }}</option>
                    @endforeach
                </select>
                @error('akreditasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
