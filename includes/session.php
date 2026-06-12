<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check login status. If not logged in, redirect to login page.
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
