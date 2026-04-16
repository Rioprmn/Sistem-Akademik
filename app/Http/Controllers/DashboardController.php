<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalJurusan'    => Jurusan::count(),
            'totalMahasiswa'  => Mahasiswa::count(),
            'totalMatakuliah' => Matakuliah::count(),
        ]);
    }
}
