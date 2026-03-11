<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
use App\RegisteredUser;
use Exception;
use Illuminate\Auth\Events\Registered;
use Log;

// naming conventions yaar EmailJob--yes
class Emailjob implements ShouldQueue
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
             'title' => $this->data['title'],
             'category'=>  $this->data['category'],
             'message' => $this->data['message'],
             'mobile' => $this->data['mobile'],
             'team' => $this->data['team'],
             'email' => $this->data['email'],
         );
        Mail::to('support@sportsinning.com')->send(new SendMail($newdata));
    }
}
