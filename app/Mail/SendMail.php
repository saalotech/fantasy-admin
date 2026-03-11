<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;
    public $newdata;
    public function __construct($newdata)
    {  
        $this->data = $newdata;
    }
    public function build(){  
        if($this->data['email'] != ''){
            $email = $this->data['email'];
        }else{
            $email = 'no-reply@sportsinning.com';
        } 
        $this->from($email)
        ->subject($this->data['title'])->view('emails.customer.welcome.email')
        ->with('data', $this->data);
    } 
}
