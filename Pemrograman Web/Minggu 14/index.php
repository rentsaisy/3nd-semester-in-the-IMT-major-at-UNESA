<?php
require_once __DIR__ . '/config/helpers.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

switch ($_SESSION['role']) {
    case 'admin':
        header("Location: admin/dashboard.php");
        break;
    case 'dosen':
        header("Location: dosen/dashboard.php");
        break;
    case 'mahasiswa':
        header("Location: mahasiswa/dashboard.php");
        break;
    default:
        http_response_code(403);
        exit("Unknown user role.");
}
exit;
