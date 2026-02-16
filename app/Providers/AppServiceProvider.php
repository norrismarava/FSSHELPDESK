<?php

namespace App\Providers;

use Illuminate\Mail\Events\MessageSent;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();
        Vite::prefetch(concurrency: 3);

        Event::listen(MessageSent::class, function (MessageSent $event) {
            try {
                $to = [];
                foreach ($event->message->getTo() ?? [] as $addr) {
                    $to[] = method_exists($addr, 'getAddress') ? $addr->getAddress() : (string) $addr;
                }
                Log::info('Mail sent', [
                    'subject' => $event->message->getSubject(),
                    'to' => $to,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Mail sent event logging failed', ['error' => $e->getMessage()]);
            }
        });
        Event::listen('Illuminate\Mail\Events\MessageFailed', function ($event) {
            try {
                $to = [];
                foreach ($event->message->getTo() ?? [] as $addr) {
                    $to[] = method_exists($addr, 'getAddress') ? $addr->getAddress() : (string) $addr;
                }
                Log::error('Mail failed', [
                    'subject' => $event->message->getSubject(),
                    'to' => $to,
                    'error' => $event->exception ? $event->exception->getMessage() : null,
                ]);
            } catch (\Throwable $e) {
                Log::error('Mail failed event logging error', ['error' => $e->getMessage()]);
            }
            });
        Queue::before(function ($connection, $job) {
            try {
                Log::info('Queue before job', [
                    'connection' => $connection,
                    'job_name' => method_exists($job, 'resolveName') ? $job->resolveName() : get_class($job),
                    'queue' => method_exists($job, 'getQueue') ? $job->getQueue() : null,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Queue before job logging failed', ['error' => $e->getMessage()]);
            }
        });
        Queue::after(function ($connection, $job) {
            try {
                Log::info('Queue after job', [
                    'connection' => $connection,
                    'job_name' => method_exists($job, 'resolveName') ? $job->resolveName() : get_class($job),
                    'queue' => method_exists($job, 'getQueue') ? $job->getQueue() : null,
                ]);
            } catch (\Throwable $e) {
                Log::warning('Queue after job logging failed', ['error' => $e->getMessage()]);
            }
        });
        Queue::exceptionOccurred(function ($connection, $job, $exception) {
            try {
                Log::error('Queue job exception', [
                    'connection' => $connection,
                    'job_name' => method_exists($job, 'resolveName') ? $job->resolveName() : get_class($job),
                    'queue' => method_exists($job, 'getQueue') ? $job->getQueue() : null,
                    'error' => $exception->getMessage(),
                    'trace' => config('app.debug') ? $exception->getTraceAsString() : null,
                ]);
            } catch (\Throwable $e) {
                Log::error('Queue exception logging failed', ['error' => $e->getMessage()]);
            }
        });
        Event::listen(JobFailed::class, function (JobFailed $event) {
            try {
                Log::error('Queue job failed', [
                    'connection' => $event->connectionName,
                    'job_name' => method_exists($event->job, 'resolveName') ? $event->job->resolveName() : get_class($event->job),
                    'queue' => method_exists($event->job, 'getQueue') ? $event->job->getQueue() : null,
                    'error' => $event->exception->getMessage(),
                    'trace' => config('app.debug') ? $event->exception->getTraceAsString() : null,
                ]);
            } catch (\Throwable $e) {
                Log::error('JobFailed event logging failed', ['error' => $e->getMessage()]);
            }
        });
        }
    
    }

