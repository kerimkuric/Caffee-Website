<?php

/**
 * Writes one line to info.log for every request:
 * GET /api/orders 200 user=2 role=customer 35ms
 */
class RequestLogMiddleware
{
    public function before(): void
    {
        $start = microtime(true);

        // The status is only known at the end, so the line is written on shutdown.
        // This also works for requests that ended with an error (401, 403, 404, 500).
        register_shutdown_function(function () use ($start) {
            $ms = round((microtime(true) - $start) * 1000);
            Logger::info(self::describe(http_response_code()) . " {$ms}ms");
        });
    }

    /** "METHOD /path STATUS user=ID role=ROLE" - also used by ErrorMiddleware */
    public static function describe(int $status): string
    {
        $user = Flight::get('user');
        $path = parse_url(Flight::request()->url, PHP_URL_PATH);
        return Flight::request()->method . " $path $status"
            . ' user=' . ($user['id'] ?? '-')
            . ' role=' . ($user['role'] ?? 'guest');
    }
}
