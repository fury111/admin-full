<?php
include 'admin_header.php';
require_once 'AdminUser.php';

$user_id = $_GET['id'] ?? null;

if (!$user_id || !is_numeric($user_id)) {
    $_SESSION['error'] = "Invalid user ID.";
    header("Location: users.php");
    exit;
}

$adminUser = new AdminUser();
$user = $adminUser->getUserById($user_id);

if (!$user) {
    $_SESSION['error'] = "User not found.";
    header("Location: users.php");
    exit;
}



if ($adminUser->softDeleteUser($user_id)) {
    $_SESSION['success'] = "User deleted successfully.";
} else {
    $_SESSION['error'] = "Failed to delete user.";
}

header("Location: users.php");
exit;