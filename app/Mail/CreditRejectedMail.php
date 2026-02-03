<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CreditRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $response_detail;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($application, $response_detail)
    {
        $this->application = $application;
        $this->response_detail = $response_detail;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('Layanan@banklampung.com', 'Bank Lampung')
                    ->subject('Pengajuan Kredit Ditolak - ' . $this->application->resi_number)
                    ->view('mail.creditRejected')
                    ->with([
                        'application' => $this->application,
                        'response_detail' => $this->response_detail,
                    ]);
    }
}
