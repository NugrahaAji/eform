<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $complaint;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($complaint)
    {
        $this->complaint = $complaint;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('Layanan@banklampung.com', 'Bank Lampung')
                    ->subject('Pengaduan berhasil dikirim - ' . $this->complaint->resi_number)
                    ->view('mail.complaintNotification')
                    ->with([
                        'complaint' => $this->complaint,
                    ]);
    }
}
