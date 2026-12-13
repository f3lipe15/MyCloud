<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (($_SESSION['loggedin'] ?? false) !== true
    || !is_string($_SESSION['username'] ?? null)
    || $_SESSION['username'] === '') {
    header('Location: index3.php');
    exit;
}

header('Cache-Control: private, no-store');
