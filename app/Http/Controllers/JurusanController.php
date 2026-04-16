<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index(Request $request)
    {
        $jurusan = Jurusan::when($request->search, fn($q) => $q->where('nama_jurusan', 'like', "%{$request->search}%"))
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('jurusan.index', compact('jurusan'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:100',
            'akreditasi'   => 'required|in:A,B,C',
        ]);

        Jurusan::create($request->only('nama_jurusan', 'akreditasi'));
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function edit(Jurusan $jurusan)
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama_jurusan' => 'required|string|max:100',
            'akreditasi'   => 'required|in:A,B,C',
        ]);

        $jurusan->update($request->only('nama_jurusan', 'akreditasi'));
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();
        return redirect()->route('jurusan.index')->with('success', 'Jurusan berhasil dihapus.');
    }
}
