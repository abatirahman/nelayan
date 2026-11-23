<?php

namespace App\Mail;

use App\Models\BackupLog;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class DatabaseBackupMail extends Mailable
{
    public function __construct(
        public BackupLog $log,
        public ?string $attachmentPath = null,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '[SIM Nelayan] Backup Database '.now()->format('d/m/Y H:i'));
    }

    public function content(): Content
    {
        $size = number_format(($this->log->size_bytes ?? 0) / 1048576, 2);
        $note = $this->attachmentPath
            ? 'File backup terlampir pada email ini.'
            : 'File melebihi batas lampiran, sehingga tidak dilampirkan. File tersimpan di server (storage/app/private/backups).';
        $pw = config('backup.zip_password') ? '<p>Arsip ZIP dilindungi password (BACKUP_ZIP_PASSWORD).</p>' : '';

        $html = '<p>Backup database SIM Nelayan berhasil dibuat.</p><ul>'
            .'<li>File: '.e($this->log->filename).'</li>'
            .'<li>Ukuran: '.$size.' MB</li>'
            .'<li>Pemicu: '.e($this->log->trigger).'</li>'
            .'<li>Waktu: '.e(now()->toDateTimeString()).'</li></ul>'
            .'<p>'.e($note).'</p>'.$pw
            .'<p style="color:#64748b;font-size:12px">Email otomatis — simpan lampiran di tempat aman, berisi data sensitif.</p>';

        return new Content(htmlString: $html);
    }

    public function attachments(): array
    {
        return $this->attachmentPath ? [Attachment::fromPath($this->attachmentPath)->as(basename($this->attachmentPath))] : [];
    }
}
