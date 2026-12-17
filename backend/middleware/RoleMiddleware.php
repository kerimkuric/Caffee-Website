<?php

/**
 * Authorization: what are you allowed to do?
 * Runs after AuthMiddleware. Wrong role -> 403.
 * Usage: ->addMiddleware([new AuthMiddleware(), new RoleMiddleware('admin')])
 */
class RoleMiddleware
{
    private array $roles;

    public function __construct(string ...$roles)
    {
        $this->roles = $roles;
    }

    public function before($params): void
    {
        $user = Flight::get('user');
        if (!$user || !in_array($user['role'], $this->roles, true)) {
            throw new AppException('You do not have permission to do this', 403);
        }
    }
}
