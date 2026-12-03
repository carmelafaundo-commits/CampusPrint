<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function requireLogin() {

    if (!isset($_SESSION["user_id"])) {
        header("Location: /school_printing_system/login.php");
        exit;
    }

}

// Check user role
function requireRole($role) {

    requireLogin();

    if ($_SESSION["role"] !== $role) {

        if ($_SESSION["role"] === "admin") {
            header("Location: /school_printing_system/admin/dashboard.php");
        } else {
            header("Location: /school_printing_system/student/dashboard.php");
        }

        exit;
    }

}

?>
