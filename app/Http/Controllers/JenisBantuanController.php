<?php

namespace App\Http\Controllers;

use App\Models\JenisBantuan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JenisBantuanController extends Controller
{
    public function index(Request $request)
    {
        $query = JenisBantuan::withCount('distribusis');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_bantuan', 'like', "%{$search}%")
                    ->orWhere('satuan', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $jenisBantuans = $query->orderBy('nama_bantuan')
            ->paginate(10)
            ->withQueryString();

        return view('jenis_bantuan.index', compact('jenisBantuans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bantuan' => [
                'required',
                'string',
                'max:255',
                Rule::unique('jenis_bantuans', 'nama_bantuan'),
            ],
            'satuan' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ], [
            'nama_bantuan.required' => 'Nama jenis bantuan wajib diisi.',
            'nama_bantuan.unique' => 'Nama sudah terdaftar di sistem. Gunakan nama yang berbeda.',
            'satuan.required' => 'Satuan jenis bantuan wajib diisi.',
        ]);

        JenisBantuan::create($validated);

        return redirect()->route('jenis-bantuan.index')->with('success', 'Data Jenis Bantuan berhasil ditambahkan.');
    }

    public function update(Request $request, JenisBantuan $jenisBantuan)
    {
        $validated = $request->validate([
            'nama_bantuan' => [
                'required',
                'string',
                'max:255',
                Rule::unique('jenis_bantuans', 'nama_bantuan')->ignore($jenisBantuan->id),
            ],
            'satuan' => 'required|string|max:100',
            'keterangan' => 'nullable|string',
        ], [
            'nama_bantuan.required' => 'Nama jenis bantuan wajib diisi.',
            'nama_bantuan.unique' => 'Nama sudah terdaftar di sistem. Gunakan nama yang berbeda.',
            'satuan.required' => 'Satuan jenis bantuan wajib diisi.',
        ]);

        $jenisBantuan->update($validated);

        return redirect()->route('jenis-bantuan.index')->with('success', 'Data Jenis Bantuan berhasil diperbarui.');
    }

    public function destroy(JenisBantuan $jenisBantuan)
    {
        if ($jenisBantuan->distribusis()->exists()) {
            return back()->with('error', 'Data tidak dapat dihapus karena masih digunakan pada data kelompok atau distribusi bantuan.');
        }

        $jenisBantuan->delete();

        return redirect()->route('jenis-bantuan.index')->with('success', 'Data Jenis Bantuan berhasil dihapus.');
    }
}
