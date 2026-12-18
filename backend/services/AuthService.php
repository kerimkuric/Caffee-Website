<?php
require_once __DIR__ . '/UserService.php';
require_once __DIR__ . '/../dao/UserDao.php';

use Firebase\JWT\JWT;

class AuthService
{
    private const TOKEN_LIFETIME = 60 * 60 * 24; // 24 hours, in seconds

    private UserService $userService;
    private UserDao $userDao;

    public function __construct()
    {
        $this->userService = new UserService();
        $this->userDao = new UserDao();
    }

    public function register(array $data): array
    {
        $data['role'] = 'customer'; // never trust a role sent by the client
        $user = $this->userService->createUser($data); // validates and hashes the password
        Logger::info('REGISTER user=' . $user['id'] . ' email=' . $user['email']);
        return ['user' => $user, 'token' => $this->createToken($user)];
    }

    public function login(array $data): array
    {
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';
        if (!is_string($email) || !is_string($password) || trim($email) === '' || $password === '') {
            throw new AppException('Email and password are required');
        }

        $user = $this->userDao->getByEmail(trim($email));
        // The same answer for an unknown email and a wrong password
        if (!$user || !password_verify($password, $user['password_hash'])) {
            Logger::error('LOGIN FAILED email=' . $email);
            throw new AppException('Invalid email or password', 401);
        }

        Logger::info('LOGIN user=' . $user['id'] . ' email=' . $user['email']);
        $user = $this->userService->publicUser($user);
        return ['user' => $user, 'token' => $this->createToken($user)];
    }

    private function createToken(array $user): string
    {
        $payload = [
            'user' => [
                'id' => (int) $user['id'],
                'email' => $user['email'],
                'role' => $user['role'],
            ],
            'iat' => time(),
            'exp' => time() + self::TOKEN_LIFETIME,
        ];
        return JWT::encode($payload, Config::JWT_SECRET(), 'HS256');
    }
}
