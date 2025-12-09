<?php
require_once __DIR__ . '/config.php';

function initSession() {
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'lifetime' => SESSION_LIFETIME,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Strict'
        ]);
        session_start();
    }
}

function isLoggedIn() {
    initSession();
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function login($username, $password) {
    $db = getDB();
    $stmt = $db->prepare('SELECT id, username, password FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        initSession();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        $stmt = $db->prepare('UPDATE users SET last_login = datetime("now") WHERE id = ?');
        $stmt->execute([$user['id']]);

        return true;
    }
    return false;
}

function logout() {
    initSession();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

function getCurrentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username']
    ];
}

function createUser($username, $password) {
    $db = getDB();
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $db->prepare('INSERT INTO users (username, password, created_at) VALUES (?, ?, datetime("now"))');
    return $stmt->execute([$username, $hash]);
}

function updatePassword($userId, $newPassword) {
    $db = getDB();
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $db->prepare('UPDATE users SET password = ? WHERE id = ?');
    return $stmt->execute([$hash, $userId]);
}

function deleteUser($userId) {
    $db = getDB();
    $stmt = $db->prepare('SELECT COUNT(*) as count FROM users');
    $stmt->execute();
    $result = $stmt->fetch();
    if ($result['count'] <= 1) {
        return false;
    }
    $stmt = $db->prepare('DELETE FROM users WHERE id = ?');
    return $stmt->execute([$userId]);
}

function getAllUsers() {
    $db = getDB();
    $stmt = $db->query('SELECT id, username, created_at, last_login FROM users ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function usernameExists($username) {
    $db = getDB();
    $stmt = $db->prepare('SELECT COUNT(*) as count FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $result = $stmt->fetch();
    return $result['count'] > 0;
}
