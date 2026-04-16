@extends('layouts.app')
@section('title', 'Edit Matakuliah')

@section('content')
<div class="card" style="max-width: 540px;">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold">Edit Matakuliah</h6>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('matakuliah.update', $matakuliah) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Matakuliah <span class="text-danger">*</span></label>
                <input type="text" name="nama_matakuliah" class="form-control @error('nama_matakuliah') is-invalid @enderror"
                    value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}">
                @error('nama_matakuliah')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">SKS <span class="text-danger">*</span></label>
                <input type="number" name="sks" class="form-control @error('sks') is-invalid @enderror"
                    value="{{ old('sks', $matakuliah->sks) }}" min="1" max="6">
                @error('sks')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label">Jurusan <span class="text-danger">*</span></label>
                <select name="id_jurusan" class="form-select @error('id_jurusan') is-invalid @enderror">
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id_jurusan }}"
                            {{ old('id_jurusan', $matakuliah->id_jurusan) == $j->id_jurusan ? 'selected' : '' }}>
                            {{ $j->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
                @error('id_jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Update</button>
                <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
