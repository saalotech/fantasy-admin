<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class RegisterUser extends Mailable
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
            return $this->subject('Please Verify your account')->view('admin.mail.registerUser')
            ->with('mailContent', $this->mailContent);
        }catch (Exception $e) {
            Log::error('Exception in ForgotPassword in app/Mail/ForgotPassword --- '.$e->getMessage());
        }
    }
}
