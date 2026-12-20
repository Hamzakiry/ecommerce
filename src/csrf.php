<?php

class CSRF {
    
    static public function validateToken($token) {
        return is_string($token) && isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    static public function generateToken() {
        return bin2hex(random_bytes(32));
    }

    static public function csrfInputField() {
        $token = $_SESSION['csrf_token'] ?? self::generateToken();
        $_SESSION['csrf_token'] = $token;
        echo '<input name="token" value="' . $token . '" hidden>';
    }
}