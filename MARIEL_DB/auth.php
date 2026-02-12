<?php
// auth.php
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// OPTIONAL: use if you want role checks
function require_role(string $role): void {
    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== $role) {
        http_response_code(403);
        echo "403 Forbidden - You do not have access to this page.";
        exit;
    }
}
