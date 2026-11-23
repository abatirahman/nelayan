<?php

namespace Database\Seeders;

use App\Models\Desa;
use App\Models\Distribusi;
use App\Models\JenisBantuan;
use App\Models\Kelompok;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users (role tidak mass-assignable -> di-set eksplisit via forceFill)
        $superPassword = env('SUPER_ADMIN_PASSWORD');
        $generated = null;
        if (! $superPassword) {
            $superPassword = $generated = Str::random(16);
        }

        $accounts = [
            ['superadmin', 'Super Administrator', 'superadmin@bengkalis.go.id', $superPassword, 'super_admin'],
            ['admin', 'Administrator', 'admin@bengkalis.go.id', 'admin123', 'admin'],
            ['petugas', 'fahmi', 'fahmi@bengkalis.go.id', 'petugas123', 'petugas'],
        ];

        foreach ($accounts as [$username, $name, $email, $password, $role]) {
            $user = User::firstOrNew(['username' => $username]);
            if (! $user->exists) {
                $user->forceFill([
                    'name' => $name, 'email' => $email,
                    'password' => Hash::make($password), 'role' => $role,
                ])->save();
                if ($role === 'super_admin' && $generated && $this->command) {
                    $this->command->warn("Super Admin dibuat. username=superadmin password={$generated} (segera ganti/simpan!)");
                }
            }
        }

        // Desa Data
        $desasData = [
            ['nama_desa' => 'Kelapapati', 'kecamatan' => 'Bengkalis', 'kabupaten' => 'Bengkalis'],
            ['nama_desa' => 'Meskom', 'kecamatan' => 'Kec. Bengkalis', 'kabupaten' => 'Kab. Bengkalis'],
            ['nama_desa' => 'Pangkalan Batang', 'kecamatan' => 'Kec. Bengkalis', 'kabupaten' => 'Kab. Bengkalis'],
            ['nama_desa' => 'Prapat Tunggal', 'kecamatan' => 'Kec. Bengkalis', 'kabupaten' => 'Kab. Bengkalis'],
            ['nama_desa' => 'Simpang Ayam', 'kecamatan' => 'Kec. Bengkalis', 'kabupaten' => 'Kab. Bengkalis'],
            ['nama_desa' => 'Teluk Latak', 'kecamatan' => 'Kec. Bengkalis', 'kabupaten' => 'Kab. Bengkalis'],
        ];

        $desaModels = [];
        foreach ($desasData as $d) {
            $desaModels[$d['nama_desa']] = Desa::firstOrCreate(
                ['nama_desa' => $d['nama_desa']],
                ['kecamatan' => $d['kecamatan'], 'kabupaten' => $d['kabupaten']]
            );
        }

        // Jenis Bantuan
        $jenisData = [
            ['nama_bantuan' => 'BBM Solar', 'satuan' => 'Liter', 'keterangan' => 'Bantuan bahan bakar minyak'],
            ['nama_bantuan' => 'Jaring Ikan', 'satuan' => 'Unit', 'keterangan' => 'Jaring ukuran 2 inch'],
            ['nama_bantuan' => 'Kantong Es', 'satuan' => 'Paket', 'keterangan' => 'Untuk pendingin ikan'],
            ['nama_bantuan' => 'Mesin Tempel', 'satuan' => 'Unit', 'keterangan' => 'Mesin 5 PK'],
            ['nama_bantuan' => 'Pelampung', 'satuan' => 'Unit', 'keterangan' => 'Pelampung jaring'],
        ];

        $jenisModels = [];
        foreach ($jenisData as $j) {
            $jenisModels[$j['nama_bantuan']] = JenisBantuan::firstOrCreate(
                ['nama_bantuan' => $j['nama_bantuan']],
                ['satuan' => $j['satuan'], 'keterangan' => $j['keterangan']]
            );
        }

        // Kelompok Data
        $kelompokData = [
            [
                'no_register' => '3201010101010004',
                'nama_kelompok' => 'ASEP',
                'jenis_kelompok' => 'Nelayan',
                'status' => 'Aktif',
                'alamat' => 'Jl. Harapan No. 8',
                'no_hp' => '081234567893',
                'desa' => 'Meskom',
            ],
            [
                'no_register' => '3201010101010003',
                'nama_kelompok' => 'BUDI',
                'jenis_kelompok' => 'Pengolahan Hasil Ikan',
                'status' => 'Aktif',
                'alamat' => 'Jl. Berkah',
                'no_hp' => '081234567892',
                'desa' => 'Pangkalan Batang',
            ],
            [
                'no_register' => '3201010101010002',
                'nama_kelompok' => 'DUDUNG',
                'jenis_kelompok' => 'Budidaya Ikan',
                'status' => 'Aktif',
                'alamat' => 'Jl. Pantai No. 45',
                'no_hp' => '081234567891',
                'desa' => 'Teluk Latak',
            ],
            [
                'no_register' => 'REG-TEST-1789280514',
                'nama_kelompok' => 'Kelompok Mina Uji Coba',
                'jenis_kelompok' => 'Budidaya Ikan',
                'status' => 'Aktif',
                'alamat' => 'Pesisir Pantai Indah',
                'no_hp' => '081299998888',
                'desa' => 'Simpang Ayam',
            ],
            [
                'no_register' => '3201010101010001',
                'nama_kelompok' => 'TATANG',
                'jenis_kelompok' => 'Nelayan',
                'status' => 'Aktif',
                'alamat' => 'Jl. Nelayan No. 12',
                'no_hp' => '081234567890',
                'desa' => 'Simpang Ayam',
            ],
            [
                'no_register' => '3201010101010005',
                'nama_kelompok' => 'TOTONG',
                'jenis_kelompok' => 'Nelayan',
                'status' => 'Aktif',
                'alamat' => 'Kampung Nelayan',
                'no_hp' => '081234567894',
                'desa' => 'Prapat Tunggal',
            ],
            [
                'no_register' => '3201010101010006',
                'nama_kelompok' => 'BAHARI JAYA',
                'jenis_kelompok' => 'Nelayan',
                'status' => 'Aktif',
                'alamat' => 'Jl. Laut Utama No. 05',
                'no_hp' => '081234567895',
                'desa' => 'Kelapapati',
            ],
        ];

        $kelompokModels = [];
        foreach ($kelompokData as $k) {
            $desaId = isset($desaModels[$k['desa']]) ? $desaModels[$k['desa']]->id : null;
            $kelompokModels[$k['nama_kelompok']] = Kelompok::firstOrCreate(
                ['no_register' => $k['no_register']],
                [
                    'nama_kelompok' => $k['nama_kelompok'],
                    'jenis_kelompok' => $k['jenis_kelompok'],
                    'status' => $k['status'],
                    'alamat' => $k['alamat'],
                    'no_hp' => $k['no_hp'],
                    'desa_id' => $desaId,
                ]
            );
        }

        // Distribusi Data
        $distribusiData = [
            [
                'kelompok' => 'Kelompok Mina Uji Coba',
                'bantuan' => 'Jaring Ikan',
                'jumlah' => 4,
                'asal_bantuan' => 'Pemerintah Kabupaten Bengkalis',
                'tanggal' => '2026-09-13',
                'tahun' => 2026,
            ],
            [
                'kelompok' => 'TATANG',
                'bantuan' => 'Pelampung',
                'jumlah' => 50,
                'asal_bantuan' => 'Pemerintah Desa',
                'tanggal' => '2026-06-01',
                'tahun' => 2026,
            ],
            [
                'kelompok' => 'TOTONG',
                'bantuan' => 'Kantong Es',
                'jumlah' => 5,
                'asal_bantuan' => 'Pemerintah Provinsi Riau',
                'tanggal' => '2026-05-22',
                'tahun' => 2026,
            ],
            [
                'kelompok' => 'ASEP',
                'bantuan' => 'Mesin Tempel',
                'jumlah' => 1,
                'asal_bantuan' => 'Kementerian Kelautan dan Perikanan',
                'tanggal' => '2026-05-20',
                'tahun' => 2026,
            ],
            [
                'kelompok' => 'BUDI',
                'bantuan' => 'BBM Solar',
                'jumlah' => 200,
                'asal_bantuan' => 'Pemerintah Provinsi Riau',
                'tanggal' => '2026-04-10',
                'tahun' => 2026,
            ],
            [
                'kelompok' => 'DUDUNG',
                'bantuan' => 'Jaring Ikan',
                'jumlah' => 2,
                'asal_bantuan' => 'Pemerintah Desa',
                'tanggal' => '2026-03-15',
                'tahun' => 2026,
            ],
            [
                'kelompok' => 'BAHARI JAYA',
                'bantuan' => 'Pelampung',
                'jumlah' => 10,
                'asal_bantuan' => 'Kementerian Kelautan dan Perikanan',
                'tanggal' => '2026-02-01',
                'tahun' => 2026,
            ],
        ];

        foreach ($distribusiData as $dist) {
            $kelompok = $kelompokModels[$dist['kelompok']] ?? null;
            $bantuan = $jenisModels[$dist['bantuan']] ?? null;

            if ($kelompok && $bantuan) {
                Distribusi::create([
                    'kelompok_id' => $kelompok->id,
                    'jenis_bantuan_id' => $bantuan->id,
                    'jumlah' => $dist['jumlah'],
                    'asal_bantuan' => $dist['asal_bantuan'],
                    'tanggal' => $dist['tanggal'],
                    'tahun' => $dist['tahun'],
                    'keterangan' => 'Penyaluran program bantuan pendataan nelayan',
                ]);
            }
        }
    }
}
