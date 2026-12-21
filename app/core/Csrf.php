<?php
/**
 * Class Csrf
 */
class Csrf
{
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string
    {
        if (!Session::has(self::SESSION_KEY)) {
            Session::set(self::SESSION_KEY, bin2hex(random_bytes(32)));
        }
        return (string) Session::get(self::SESSION_KEY);
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">';
    }

    public static function verify(?string $submittedToken): bool
    {
        $storedToken = (string) Session::get(self::SESSION_KEY, '');
        if ($storedToken === '' || empty($submittedToken)) {
            return false;
        }
        return hash_equals($storedToken, $submittedToken);
    }
}
