<?php
// controller/delete-account.php
session_start();
require_once __DIR__ . '/userC.php';
use Controller\UserController;

if (empty($_SESSION['user_id'])) {
    header('Location: /view/FrontOffice/login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /view/FrontOffice/user-dashboard.php');
    exit;
}

$userId = (int)$_SESSION['user_id'];
$ctrl = new UserController();
$ok = $ctrl->deleteAccount($userId);

if ($ok) {
    session_unset();
    session_destroy();
    header('Location: /view/FrontOffice/login.php?deleted=1');
    exit;
}

header('Location: /view/FrontOffice/user-dashboard.php?error=delete_failed');
exit;