<?php

namespace App\Listeners;

use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Log;

class LogSentMessage
{
    /**
     * Handle the event.
     *
     * @param  \Illuminate\Mail\Events\MessageSent  $event
     * @return void
     */
    public function handle(MessageSent $event)
    {
        try {
            $message = $event->message;
            $to = [];
            foreach ($message->getTo() ?? [] as $addr => $name) {
                $to[] = $addr;
            }

            Log::info('Mail Transport Sent', [
                'to' => $to,
                'subject' => $message->getSubject(),
                'headers' => $message->getHeaders()->toString(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed logging MessageSent', ['error' => $e->getMessage()]);
        }
    }
}
