<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Log;

class ForgotPassword extends Mailable
{
    use Queueable, SerializesModels;
    public $mailContent;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mailContent)
    {
        $this->mailContent = $mailContent;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        try{
            Log::info('message '. print_r($this->mailContent,1));
            return $this->subject('Reset your password')->view('admin.mail.forgotPassword');
        }catch (Exception $e) {
            Log::error('Exception in ForgotPassword in app/Mail/ForgotPassword --- '.$e->getMessage());
        }
    }
}
