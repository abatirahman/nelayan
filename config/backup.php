<?php

return [
    /*
    | Penerima email backup database (default dapat diubah Super Admin di dashboard).
    */
    'recipient' => env('BACKUP_MAIL_TO', 'simnelayan@gmail.com'),

    /*
    | Batas ukuran lampiran (MB). Di atas batas ini file TIDAK dilampirkan
    | (email notifikasi tetap dikirim, file tersimpan lokal). Gmail maks 25 MB.
    */
    'max_attachment_mb' => (int) env('BACKUP_MAX_ATTACHMENT_MB', 20),

    /*
    | Jika diisi, arsip ZIP dienkripsi AES-256 dengan password ini (sangat disarankan,
    | karena dump berisi data pengguna & hash password).
    */
    'zip_password' => env('BACKUP_ZIP_PASSWORD'),

    /* Jumlah arsip ZIP terakhir yang disimpan lokal di storage/app/private/backups. */
    'keep_local' => (int) env('BACKUP_KEEP_LOCAL', 3),

    /* Binary dump (override bila tidak ada di PATH). */
    'mysqldump_path' => env('BACKUP_MYSQLDUMP_PATH', 'mysqldump'),
    'pg_dump_path' => env('BACKUP_PG_DUMP_PATH', 'pg_dump'),

    /* Nama koneksi database yang dibackup; kosong = koneksi default. */
    'connection' => env('BACKUP_DB_CONNECTION'),

    'timeout' => (int) env('BACKUP_TIMEOUT', 300),

    /* Minimal selang antar backup terjadwal (hari) — scheduler berjalan mingguan. */
    'interval_days' => 14,
];
