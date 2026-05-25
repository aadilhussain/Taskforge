<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class EventServiceProvice extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
    protected $listen = [

        \App\Events\TaskCreated::class => [

            \App\Listeners\LogTaskCreated::class,

        ],

    ];
}
