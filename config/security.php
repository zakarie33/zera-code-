<?php
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRF($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function csrfField() {
    return '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
}

function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function rateLimit($key, $maxAttempts = 5, $decayMinutes = 15) {
    $cacheKey = 'rate_limit_' . $key;
    if (!isset($_SESSION[$cacheKey])) {
        $_SESSION[$cacheKey] = ['attempts' => 0, 'expires' => time() + ($decayMinutes * 60)];
    }
    if (time() > $_SESSION[$cacheKey]['expires']) {
        $_SESSION[$cacheKey] = ['attempts' => 0, 'expires' => time() + ($decayMinutes * 60)];
    }
    $_SESSION[$cacheKey]['attempts']++;
    return $_SESSION[$cacheKey]['attempts'] <= $maxAttempts;
}
