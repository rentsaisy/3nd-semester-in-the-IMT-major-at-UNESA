<?php
require_once __DIR__ . '/../config/helpers.php';

function requireLogin(): void {
    if (!isset($_SESSION['user_id'])) {
        flash('Please log in first.', 'error');
        redirect('/praktikum_auth/auth/login.php');
    }
}

function requireRole(string $role): void {
    requireLogin();
    if (($_SESSION['role'] ?? '') !== $role) {
        http_response_code(403);
        exit('403 - You are not authorized to access this page.');
    }
}

function requireAnyRole(array $roles): void {
    requireLogin();
    if (!in_array($_SESSION['role'] ?? '', $roles, true)) {
        http_response_code(403);
        exit('403 - You are not authorized to access this page.');
    }
}
