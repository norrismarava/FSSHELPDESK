<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\TrimStrings as Middleware;
use Illuminate\Support\Facades\Log;

class TrimStrings extends Middleware
{
    /**
     * The names of the attributes that should not be trimmed.
     *
     * @var array<int, string>
     */
    protected $except = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Transform the given value.
     *
     * @param  string  $key
     * @param  mixed  $value
     * @return mixed
     */
    protected function transform($key, $value)
    {
        try {
            return parent::transform($key, $value);
        } catch (\Throwable $e) {
            Log::error('TrimStrings middleware failed', [
                'key' => $key,
                'type' => gettype($value),
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return $value;
        }
    }
}
