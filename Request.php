<?php
class Request {
    public static function method(): string {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }
    public static function path(): string {
        return parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    }
    public static function input(string $key, $default = null) {
        $body = json_decode(file_get_contents('php://input'), true) ?? [];
        return $_POST[$key] ?? $body[$key] ?? $default;
    }
}
