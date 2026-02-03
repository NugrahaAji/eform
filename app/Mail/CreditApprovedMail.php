<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CreditApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($application)
    {
        $this->application = $application;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->from('Layanan@banklampung.com', 'Bank Lampung')
                    ->subject('Pengajuan Kredit Disetujui - ' . $this->application->resi_number)
                    ->view('mail.creditApproved')
                    ->with([
                        'application' => $this->application,
                    ]);
    }
}
