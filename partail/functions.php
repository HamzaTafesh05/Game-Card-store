<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function sanitize($v) {
    return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8');
}

function requireLogin() {
    if (!isset($_SESSION["user_id"])) {
        header("Location: ../user_auth/login.php");
        exit;
    }
}

function isLoggedIn(): bool {
    return isset($_SESSION["user_id"]);
}
function isAdmin(): bool {
    return isset($_SESSION["role"]) && $_SESSION["role"] === "admin";
}

?>
