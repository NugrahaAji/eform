<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResponseMail extends Mailable
{
    use Queueable, SerializesModels;

    public $complaint;
    public $responseText;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($complaint, $responseText)
    {
        $this->complaint = $complaint;
        $this->responseText = $responseText;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('Layanan@banklampung.com', 'Bank Lampung')
                    ->subject('Tanggapan Pengaduan - ' . $this->complaint->resi_number)
                    ->view('mail.complaintResponse')
                    ->with([
                        'complaint' => $this->complaint,
                        'responseText' => $this->responseText,
                    ]);
    }
}
