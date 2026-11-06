<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use App\Models\Kelompok;
use Illuminate\Http\Request;

class KelompokController extends Controller
{
    public function index(Request $request)
    {
        $query = Kelompok::with('desa');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kelompok', 'like', "%{$search}%")
                    ->orWhere('no_register', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        if ($request->filled('jenis_kelompok') && $request->jenis_kelompok !== 'Semua Jenis') {
            $query->where('jenis_kelompok', $request->jenis_kelompok);
        }

        if ($request->filled('status') && $request->status !== 'Semua Status') {
            $query->where('status', $request->status);
        }

        if ($request->filled('desa_id') && $request->desa_id !== 'Semua Desa') {
            $query->where('desa_id', $request->desa_id);
        }

        $kelompoks = $query->latest()->paginate(10)->withQueryString();
        $desas = Desa::orderBy('nama_desa')->get();

        return view('kelompok.index', compact('kelompoks', 'desas'));
    }

    public function create()
    {
        $desas = Desa::orderBy('nama_desa')->get();

        return view('kelompok.create', compact('desas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_register' => 'required|string|max:100|unique:kelompoks,no_register',
            'nama_kelompok' => 'required|string|max:255',
            'jenis_kelompok' => 'required|string',
            'status' => 'required|string',
            'desa_id' => 'nullable|exists:desas,id',
            'no_hp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
        ]);

        Kelompok::create($validated);

        return redirect()->route('kelompok.index')->with('success', 'Data Kelompok Perikanan berhasil ditambahkan.');
    }

    public function edit(Kelompok $kelompok)
    {
        $desas = Desa::orderBy('nama_desa')->get();

        return view('kelompok.edit', compact('kelompok', 'desas'));
    }

    public function update(Request $request, Kelompok $kelompok)
    {
        $validated = $request->validate([
            'no_register' => 'required|string|max:100|unique:kelompoks,no_register,'.$kelompok->id,
            'nama_kelompok' => 'required|string|max:255',
            'jenis_kelompok' => 'required|string',
            'status' => 'required|string',
            'desa_id' => 'nullable|exists:desas,id',
            'no_hp' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
        ]);

        $kelompok->update($validated);

        return redirect()->route('kelompok.index')->with('success', 'Data Kelompok Perikanan berhasil diperbarui.');
    }

    public function destroy(Kelompok $kelompok)
    {
        if ($kelompok->distribusis()->exists()) {
            return back()->with('error', 'Data tidak dapat dihapus karena masih digunakan pada data distribusi bantuan.');
        }

        $kelompok->delete();

        return redirect()->route('kelompok.index')->with('success', 'Data Kelompok Perikanan berhasil dihapus.');
    }
}
