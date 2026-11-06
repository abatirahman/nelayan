<?php

namespace App\Http\Controllers;

use App\Models\Distribusi;
use App\Models\JenisBantuan;
use App\Models\Kelompok;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DistribusiController extends Controller
{
    public function index(Request $request)
    {
        $query = Distribusi::with(['kelompok.desa', 'jenisBantuan']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('kelompok', function ($q) use ($search) {
                $q->where('nama_kelompok', 'like', "%{$search}%")
                    ->orWhere('no_register', 'like', "%{$search}%");
            });
        }

        if ($request->filled('asal_bantuan') && $request->asal_bantuan !== 'Semua Asal') {
            $query->where('asal_bantuan', $request->asal_bantuan);
        }

        if ($request->filled('tahun') && $request->tahun !== 'Semua Tahun') {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('jenis_bantuan_id') && $request->jenis_bantuan_id !== 'Semua Jenis') {
            $query->where('jenis_bantuan_id', $request->jenis_bantuan_id);
        }

        $distribusis = $query->latest('tanggal')->paginate(10)->withQueryString();

        $jenisBantuans = JenisBantuan::orderBy('nama_bantuan')->get();
        $tahuns = Distribusi::select('tahun')->whereNotNull('tahun')->distinct()->orderBy('tahun', 'desc')->pluck('tahun');
        if ($tahuns->isEmpty()) {
            $tahuns = collect([date('Y')]);
        }

        return view('distribusi.index', compact('distribusis', 'jenisBantuans', 'tahuns'));
    }

    public function create()
    {
        $kelompoks = Kelompok::with('desa')->where('status', 'Aktif')->orderBy('nama_kelompok')->get();
        $jenisBantuans = JenisBantuan::orderBy('nama_bantuan')->get();

        return view('distribusi.create', compact('kelompoks', 'jenisBantuans'));
    }

    public function store(Request $request)
    {
        $tahun = $request->filled('tanggal') ? date('Y', strtotime($request->tanggal)) : date('Y');

        $validated = $request->validate([
            'kelompok_id' => [
                'required',
                'exists:kelompoks,id',
                Rule::unique('distribusis')->where(function ($query) use ($request, $tahun) {
                    return $query->where('kelompok_id', $request->kelompok_id)
                        ->where('jenis_bantuan_id', $request->jenis_bantuan_id)
                        ->where('tahun', $tahun);
                }),
            ],
            'jenis_bantuan_id' => 'required|exists:jenis_bantuans,id',
            'jumlah' => 'required|integer|min:1',
            'kelengkapan' => 'nullable|array',
            'kelengkapan.*' => 'nullable|string|max:255',
            'asal_bantuan' => 'required|string',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ], [
            'kelompok_id.unique' => 'Kelompok ini sudah tercatat menerima jenis bantuan tersebut pada tahun anggaran '.$tahun.'.',
        ]);

        $validated['tahun'] = $tahun;

        if ($request->has('kelengkapan')) {
            $kelengkapan = array_values(array_filter(
                (array) $request->input('kelengkapan'),
                fn ($val) => filled($val)
            ));
            $validated['kelengkapan'] = ! empty($kelengkapan) ? $kelengkapan : null;
        }

        $distribusi = DB::transaction(function () use ($validated) {
            return Distribusi::create($validated);
        });

        AuditLogger::log('CREATE', 'Distribusi', $distribusi->getKey(), [], $distribusi->toArray());

        return redirect()->route('distribusi.index')->with('success', 'Catatan Distribusi Bantuan berhasil ditambahkan.');
    }

    public function edit(Distribusi $distribusi)
    {
        $kelompoks = Kelompok::with('desa')->orderBy('nama_kelompok')->get();
        $jenisBantuans = JenisBantuan::orderBy('nama_bantuan')->get();

        return view('distribusi.edit', compact('distribusi', 'kelompoks', 'jenisBantuans'));
    }

    public function update(Request $request, Distribusi $distribusi)
    {
        $tahun = $request->filled('tanggal') ? date('Y', strtotime($request->tanggal)) : date('Y');

        $validated = $request->validate([
            'kelompok_id' => [
                'required',
                'exists:kelompoks,id',
                Rule::unique('distribusis')
                    ->ignore($distribusi->id)
                    ->where(function ($query) use ($request, $tahun) {
                        return $query->where('kelompok_id', $request->kelompok_id)
                            ->where('jenis_bantuan_id', $request->jenis_bantuan_id)
                            ->where('tahun', $tahun);
                    }),
            ],
            'jenis_bantuan_id' => 'required|exists:jenis_bantuans,id',
            'jumlah' => 'required|integer|min:1',
            'kelengkapan' => 'nullable|array',
            'kelengkapan.*' => 'nullable|string|max:255',
            'asal_bantuan' => 'required|string',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
        ], [
            'kelompok_id.unique' => 'Kelompok ini sudah tercatat menerima jenis bantuan tersebut pada tahun anggaran '.$tahun.'.',
        ]);

        $validated['tahun'] = $tahun;

        if ($request->has('kelengkapan')) {
            $kelengkapan = array_values(array_filter(
                (array) $request->input('kelengkapan'),
                fn ($val) => filled($val)
            ));
            $validated['kelengkapan'] = ! empty($kelengkapan) ? $kelengkapan : null;
        } else {
            $validated['kelengkapan'] = null;
        }

        $before = $distribusi->toArray();

        DB::transaction(function () use ($distribusi, $validated) {
            $distribusi->update($validated);
        });

        // Hanya kolom yang benar-benar berubah (tanpa timestamp otomatis).
        $changedKeys = array_keys(Arr::except($distribusi->getChanges(), ['updated_at']));

        if ($changedKeys !== []) {
            AuditLogger::log(
                'UPDATE',
                'Distribusi',
                $distribusi->getKey(),
                Arr::only($before, $changedKeys),
                Arr::only($distribusi->toArray(), $changedKeys),
            );
        }

        return redirect()->route('distribusi.index')->with('success', 'Data Distribusi Bantuan berhasil diperbarui.');
    }

    public function destroy(Distribusi $distribusi)
    {
        $snapshot = $distribusi->toArray();

        $distribusi->delete();

        AuditLogger::log('DELETE', 'Distribusi', $distribusi->getKey(), $snapshot, []);

        return redirect()->route('distribusi.index')->with('success', 'Data Distribusi Bantuan berhasil dihapus.');
    }

    public function exportExcel(Request $request)
    {
        $query = Distribusi::with(['kelompok.desa', 'jenisBantuan']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('kelompok', function ($q) use ($search) {
                $q->where('nama_kelompok', 'like', "%{$search}%")
                    ->orWhere('no_register', 'like', "%{$search}%");
            });
        }

        if ($request->filled('asal_bantuan') && $request->asal_bantuan !== 'Semua Asal') {
            $query->where('asal_bantuan', $request->asal_bantuan);
        }

        if ($request->filled('tahun') && $request->tahun !== 'Semua Tahun') {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('jenis_bantuan_id') && $request->jenis_bantuan_id !== 'Semua Jenis') {
            $query->where('jenis_bantuan_id', $request->jenis_bantuan_id);
        }

        $items = $query->latest('tanggal')->get();

        $filename = 'Distribusi_Bantuan_Nelayan_Bengkalis_'.date('Ymd_His').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($items) {
            $file = fopen('php://output', 'w');
            // Add UTF-8 BOM for Excel compatibility
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            fputcsv($file, [
                'NO',
                'NO. REGISTER',
                'NAMA KELOMPOK',
                'WILAYAH DESA',
                'ALAMAT LENGKAP',
                'JENIS KELOMPOK',
                'JENIS BANTUAN',
                'KELENGKAPAN / SPESIFIKASI',
                'JUMLAH',
                'SATUAN',
                'ASAL BANTUAN',
                'TANGGAL PENYALURAN',
                'TAHUN',
                'KETERANGAN',
            ]);

            foreach ($items as $index => $item) {
                $kelengkapanText = (! empty($item->kelengkapan) && is_array($item->kelengkapan))
                    ? implode(', ', $item->kelengkapan)
                    : '-';

                fputcsv($file, [
                    $index + 1,
                    $this->sanitizeCsvField($item->kelompok->no_register ?? '-'),
                    $this->sanitizeCsvField($item->kelompok->nama_kelompok ?? '-'),
                    $this->sanitizeCsvField($item->kelompok->desa->nama_desa ?? '-'),
                    $this->sanitizeCsvField($item->kelompok->alamat ?? '-'),
                    $this->sanitizeCsvField($item->kelompok->jenis_kelompok ?? '-'),
                    $this->sanitizeCsvField($item->jenisBantuan->nama_bantuan ?? '-'),
                    $this->sanitizeCsvField($kelengkapanText),
                    $item->jumlah,
                    $this->sanitizeCsvField($item->jenisBantuan->satuan ?? 'Unit'),
                    $this->sanitizeCsvField($item->asal_bantuan),
                    $item->tanggal ? $item->tanggal->format('d/m/Y') : '-',
                    $item->tahun,
                    $this->sanitizeCsvField($item->keterangan ?? '-'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Sanitasi data untuk proteksi CSV/Excel Formula Injection (CWE-1236).
     * Jika diawali karakter formula berbahaya (=, +, -, @, \t, \r),
     * beri prefix tanda petik tunggal (') agar dibaca sebagai teks biasa di spreadsheet.
     */
    private function sanitizeCsvField(mixed $value): mixed
    {
        if (! is_string($value)) {
            return $value;
        }

        $trimmed = ltrim($value);
        if ($trimmed !== '' && in_array($trimmed[0], ['=', '+', '-', '@', "\t", "\r"])) {
            return "'".$value;
        }

        return $value;
    }
}
