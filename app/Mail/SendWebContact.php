<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendWebContact extends Mailable
{
    use Queueable, SerializesModels;
    public $newdata;
    public function __construct($newdata)
    {  
        $this->data = $newdata;
    }
    public function build()
    {   if($this->data['email'] != ''){
        $email1 = $this->data['email'];
    }   
    else{  
        $email1 = 'no-reply@sportsinning.com';
    }
    $email = 'no-reply@sportsinning.com';
        $this->from($email)
        ->replyTo($email1)
        ->subject('Contact Us-'.$this->data['subject'])->view('emails.customer.welcome.webContact')
        ->with('data', $this->data);
    } 
}
