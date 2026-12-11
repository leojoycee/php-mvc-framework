<?php
class Auth {
    public static function check() {
        return isset($_SESSION['user_id']);
    }
    public static function require() {
        if (!self::check()) {
            http_response_code(401);
            echo "Unauthorized";
            exit;
        }
    }
}
