<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendWebContact;
use App\RegisteredUser;
use Exception;
use Illuminate\Auth\Events\Registered;
use Log;
   
// naming conventions yaar EmailJob--yes
class ContactWeb implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public  $data;
    public function __construct($data)
    {
        $this->data = $data;
    }
    public function handle()
    {     
         $newdata =array(
             'name' => $this->data['name'],
             'email'=>  $this->data['email'],
             'message' => $this->data['message'],
             'subject' => $this->data['subject'],
             'mobile' => $this->data['mobile']
         );
        Mail::to('support@sportsinning.com')->send(new SendWebContact($newdata));
    }
}
