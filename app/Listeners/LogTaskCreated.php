<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Jobs\SendTaskCreatedEmail;
use PhpParser\Builder\Use_;
use Log;

class LogTaskCreated
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(object $event): void
    {
        //
        

        Log::info('New Task Created');
        SendTaskCreatedEmail::dispatch();
        
    }
}
