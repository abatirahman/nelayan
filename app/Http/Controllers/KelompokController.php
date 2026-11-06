<?php

namespace App\Http\Controllers;

use App\Models\Desa;
use App\Models\Kelompok;
use App\Services\AuditLogger;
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

        $kelompok = Kelompok::create($validated);

        // Audit Trail: Catat penambahan kelompok nelayan baru
        AuditLogger::log('CREATE', 'Kelompok', $kelompok->id, [], [
            'no_register' => $kelompok->no_register,
            'nama_kelompok' => $kelompok->nama_kelompok,
            'jenis_kelompok' => $kelompok->jenis_kelompok,
            'status' => $kelompok->status,
            'desa_id' => $kelompok->desa_id,
            'no_hp' => $kelompok->no_hp,
            'alamat' => $kelompok->alamat,
        ]);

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

        $kelompok->fill($validated);
        $kelompok->save();

        // Audit Trail: Catat pembaruan data kelompok jika ada perubahan
        $changes = $kelompok->getChanges();
        unset($changes['updated_at']);

        if (! empty($changes)) {
            $old = array_intersect_key($kelompok->getOriginal(), $changes);
            AuditLogger::log('UPDATE', 'Kelompok', $kelompok->id, $old, $changes);
        }

        return redirect()->route('kelompok.index')->with('success', 'Data Kelompok Perikanan berhasil diperbarui.');
    }

    public function destroy(Kelompok $kelompok)
    {
        if ($kelompok->distribusis()->exists()) {
            return back()->with('error', 'Data tidak dapat dihapus karena masih digunakan pada data distribusi bantuan.');
        }

        // Audit Trail: Snapshot data sebelum dihapus
        $kelompokData = [
            'no_register' => $kelompok->no_register,
            'nama_kelompok' => $kelompok->nama_kelompok,
            'jenis_kelompok' => $kelompok->jenis_kelompok,
            'status' => $kelompok->status,
            'desa_id' => $kelompok->desa_id,
            'no_hp' => $kelompok->no_hp,
            'alamat' => $kelompok->alamat,
        ];
        $kelompokId = $kelompok->id;

        $kelompok->delete();

        AuditLogger::log('DELETE', 'Kelompok', $kelompokId, $kelompokData, []);

        return redirect()->route('kelompok.index')->with('success', 'Data Kelompok Perikanan berhasil dihapus.');
    }
}
