<?php
namespace App\Security;

final class Csrf
{
    private const KEY = '_csrf';
    private function ensureSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
    }
    public function token(): string
    {
        $this->ensureSession();
        if (empty($_SESSION[self::KEY])) {
            $_SESSION[self::KEY] = bin2hex(random_bytes(16));
        }
        return $_SESSION[self::KEY];
    }
    public function check(string $token): bool
    {
        $this->ensureSession();
        return isset($_SESSION[self::KEY]) && hash_equals($_SESSION[self::KEY], $token);
    }
}
