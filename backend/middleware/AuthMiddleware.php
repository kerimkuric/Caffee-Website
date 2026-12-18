<?php

use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/**
 * Authentication: who are you?
 * Verifies the JWT before a protected route runs. No valid token -> 401.
 */
class AuthMiddleware
{
    public function before($params): void
    {
        $token = $this->readToken();
        if ($token === null) {
            throw new AppException('Missing authentication token', 401);
        }

        try {
            $decoded = JWT::decode($token, new Key(Config::JWT_SECRET(), 'HS256'));
        } catch (ExpiredException $e) {
            throw new AppException('Your session has expired. Please log in again.', 401);
        } catch (Exception $e) {
            throw new AppException('Invalid authentication token', 401);
        }

        // Every route can now use Flight::get('user')['id'] and ['role']
        Flight::set('user', (array) $decoded->user);
    }

    /** Header format:  Authorization: Bearer <token> */
    private function readToken(): ?string
    {
        // Some Apache setups rename the header after a rewrite
        $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if (preg_match('/^Bearer\s+(\S+)$/i', $header, $matches)) {
            return $matches[1];
        }
        return null;
    }
}
