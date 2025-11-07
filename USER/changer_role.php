<?php
session_start();
require_once __DIR__ . "/../db/db.php";

require_once __DIR__ . "/user.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Accès interdit.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_POST['user_id'];
    $newRole = $_POST['new_role'];

    $db = (new Database())->getConnection();
    $userModel = new User($db);

    $userModel->changerRole($userId, $newRole);
    if ($_SESSION['user']['id'] == $userId) {
        $updatedUser = $userModel->getUserById($userId);
        $_SESSION['user']['role'] = $updatedUser['role'];
    }

    $_SESSION['message'] = "Rôle mis à jour.";
    header("Location: table.php");
    exit();
}
?>