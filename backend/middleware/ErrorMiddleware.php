<?php

/**
 * The one place where errors become JSON answers.
 * Registered in index.php for Flight's 'error' and 'notFound'.
 */
class ErrorMiddleware
{
    public function handle(Throwable $e): void
    {
        if ($e instanceof AppException) {
            // Our own exception: the message is safe to show
            $status = $e->getStatus();
            $message = $e->getMessage();
            if ($status === 401 || $status === 403) {
                Logger::error(RequestLogMiddleware::describe($status) . " $message");
            }
        } else {
            // A bug or a database error: details only go to the log
            $status = 500;
            $message = 'Something went wrong on the server. Please try again later.';
            Logger::error(RequestLogMiddleware::describe($status) . ' ' . get_class($e) . ': '
                . $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')');
        }

        $this->send($message, $status);
    }

    public function notFound(): void
    {
        $this->send('Endpoint not found', 404);
    }

    private function send(string $message, int $status): void
    {
        Flight::response()->clearBody();
        Flight::json(['success' => false, 'message' => $message], $status);
        Flight::response()->send();
    }
}
