@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card border-primary">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 rounded p-3">
                    <i class="bi bi-building text-primary fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Jurusan</div>
                    <div class="fs-3 fw-bold">{{ $totalJurusan }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-success">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 rounded p-3">
                    <i class="bi bi-people text-success fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Mahasiswa</div>
                    <div class="fs-3 fw-bold">{{ $totalMahasiswa }}</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card border-warning">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 rounded p-3">
                    <i class="bi bi-book text-warning fs-3"></i>
                </div>
                <div>
                    <div class="text-muted small">Total Matakuliah</div>
                    <div class="fs-3 fw-bold">{{ $totalMatakuliah }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <h6 class="fw-semibold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h6>
        <p class="text-muted mb-0 small">Gunakan menu di sebelah kiri untuk mengelola data akademik.</p>
    </div>
</div>
@endsection
