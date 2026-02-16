<?php

namespace App\Listeners;

use Illuminate\Support\Facades\Log;

class LogFailedMessage
{
    /**
    /**
     * Handle the event.
     *
     * @param  mixed  $event
     * @return void
     */
    public function handle($event)
    {
            try {
            $message = $event->message;
            $to = [];
            foreach ($message->getTo() ?? [] as $addr => $name) {
                $to[] = $addr;
            }

            Log::error('Mail Transport Failed', [
                'to' => $to,
                'error' => $event->exception ? $event->exception->getMessage() : 'unknown',
                'subject' => method_exists($message, 'getSubject') ? $message->getSubject() : null,
                'headers' => method_exists($message, 'getHeaders') ? $message->getHeaders()->toString() : null,
            ]);
            } catch (\Throwable $e) {
                Log::error('Failed logging MessageFailed', ['error' => $e->getMessage()]);
            }
    }
}
