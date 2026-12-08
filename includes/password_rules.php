<?php
/**
 * Password rules, kept in one place so every form uses the same ones.
 * Returns a list of problems. An empty list means the password is acceptable.
 * @author Franca
 */
function passwordRuleErrors($password, $email = '') {
    $errors = [];
    $length = strlen($password);

    if ($length < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    // bcrypt, the default for password_hash, only uses the first 72 bytes
    if ($length > 72) {
        $errors[] = 'Password must be 72 characters or fewer.';
    }
    if (!preg_match('/[A-Za-z]/', $password)) {
        $errors[] = 'Password must contain at least one letter.';
    }
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password must contain at least one number.';
    }

    $tooCommon = [
        'password', 'password1', 'password123', '12345678', '123456789',
        'qwerty123', 'iloveyou', 'admin123', 'welcome1', 'abc12345',
    ];
    if (in_array(strtolower($password), $tooCommon, true)) {
        $errors[] = 'That password is too common. Please choose another.';
    }
    if ($email !== '' && strtolower($password) === strtolower($email)) {
        $errors[] = 'Password cannot be the same as your email.';
    }

    return $errors;
}
