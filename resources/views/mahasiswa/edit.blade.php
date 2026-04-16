@extends('layouts.app')
@section('title', 'Edit Mahasiswa')

@section('content')
<div class="card" style="max-width: 540px;">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold">Edit Mahasiswa</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('mahasiswa.update', $mahasiswa) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">NIM <span class="text-danger">*</span></label>
                <input type="text" name="nim" class="form-control @error('nim') is-invalid @enderror"
                    value="{{ old('nim', $mahasiswa->nim) }}">
                @error('nim')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama', $mahasiswa->nama) }}">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                <select name="id_jurusan" class="form-select @error('id_jurusan') is-invalid @enderror">
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id_jurusan }}"
                            {{ old('id_jurusan', $mahasiswa->id_jurusan) == $j->id_jurusan ? 'selected' : '' }}>
                            {{ $j->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
                @error('id_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Update</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
