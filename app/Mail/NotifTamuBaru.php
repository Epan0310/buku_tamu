<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Pesan; // Pastikan ini ada

class NotifTamuBaru extends Mailable
{
    use Queueable, SerializesModels;

    public $data_tamu;

    // 1. Terima data saat email dibuat
    public function __construct(Pesan $tamu)
    {
        $this->data_tamu = $tamu;
    }

    // 2. Judul Email
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '🔔 Pesan Baru dari ' . $this->data_tamu->nama,
        );
    }

    // 3. Tunjuk View (Kertas Suratnya)
    public function content(): Content
    {
        return new Content(
            view: 'emails.notif_tamu',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}