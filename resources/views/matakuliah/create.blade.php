@extends('layouts.app')
@section('title', 'Tambah Matakuliah')

@section('content')
<div class="card" style="max-width: 540px;">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold">Tambah Matakuliah</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('matakuliah.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Matakuliah <span class="text-danger">*</span></label>
                <input type="text" name="nama_matakuliah" class="form-control @error('nama_matakuliah') is-invalid @enderror"
                    value="{{ old('nama_matakuliah') }}" placeholder="Contoh: Algoritma & Pemrograman">
                @error('nama_matakuliah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">SKS <span class="text-danger">*</span></label>
                <input type="number" name="sks" class="form-control @error('sks') is-invalid @enderror"
                    value="{{ old('sks') }}" min="1" max="6" placeholder="1 - 6">
                @error('sks')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                <select name="id_jurusan" class="form-select @error('id_jurusan') is-invalid @enderror">
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id_jurusan }}" {{ old('id_jurusan') == $j->id_jurusan ? 'selected' : '' }}>
                            {{ $j->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
                @error('id_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
                <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
