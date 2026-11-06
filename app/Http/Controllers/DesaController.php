<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DesaController extends Controller
{
    public function index(Request $request)
    {
        $query = Desa::withCount('kelompoks');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_desa', 'like', "%{$search}%")
                    ->orWhere('kecamatan', 'like', "%{$search}%")
                    ->orWhere('kabupaten', 'like', "%{$search}%");
            });
        }

        $desas = $query->orderBy('nama_desa')
            ->paginate(10)
            ->withQueryString();

        return view('desa.index', compact('desas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_desa' => [
                'required',
                'string',
                'max:255',
                Rule::unique('desas', 'nama_desa'),
            ],
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
        ], [
            'nama_desa.required' => 'Nama desa wajib diisi.',
            'nama_desa.unique' => 'Nama sudah terdaftar di sistem. Gunakan nama yang berbeda.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'kabupaten.required' => 'Kabupaten wajib diisi.',
        ]);

        Desa::create($validated);

        return redirect()->route('desa.index')->with('success', 'Data Desa berhasil ditambahkan.');
    }

    public function update(Request $request, Desa $desa)
    {
        $validated = $request->validate([
            'nama_desa' => [
                'required',
                'string',
                'max:255',
                Rule::unique('desas', 'nama_desa')->ignore($desa->id),
            ],
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
        ], [
            'nama_desa.required' => 'Nama desa wajib diisi.',
            'nama_desa.unique' => 'Nama sudah terdaftar di sistem. Gunakan nama yang berbeda.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'kabupaten.required' => 'Kabupaten wajib diisi.',
        ]);

        $desa->update($validated);

        return redirect()->route('desa.index')->with('success', 'Data Desa berhasil diperbarui.');
    }

    public function destroy(Desa $desa)
    {
        if ($desa->kelompoks()->exists()) {
            return back()->with('error', 'Data tidak dapat dihapus karena masih digunakan pada data kelompok atau distribusi bantuan.');
        }

        $desa->delete();

        return redirect()->route('desa.index')->with('success', 'Data Desa berhasil dihapus.');
    }
}
