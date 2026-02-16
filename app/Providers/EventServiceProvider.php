<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Mail\Events\MessageFailed;
use App\Listeners\LogSentMessage;
use App\Listeners\LogFailedMessage;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array
     */
    protected $listen = [
        // ...existing events...
        MessageSent::class => [
            LogSentMessage::class,
        ],
        MessageFailed::class => [
            LogFailedMessage::class,
        ],
    ];

    // ...existing code...
}