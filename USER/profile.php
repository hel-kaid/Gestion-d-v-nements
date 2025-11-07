<?php
session_start();
require_once __DIR__ . "/../db/db.php";
require_once __DIR__ . "/user.php";
require_once __DIR__ . "/../navbar.php";

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$db = (new Database())->getConnection();
$userModel = new User($db);
$updatedUser = $userModel->getUserById($_SESSION['user']['id']);

if ($updatedUser) {
    $_SESSION['user'] = $updatedUser;
}
$currentUser = $_SESSION['user'];
?>
<style>
    body {
        background: linear-gradient(135deg, #ffecd2, #fcb69f);
        min-height: 100vh;
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
    }

    .card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
        color: #333;
    }

    .list-group-item {
        background-color: transparent;
        border: none;
        padding-left: 0;
        padding-right: 0;
    }

    .btn-outline-secondary,
    .btn-outline-danger {
        width: 48%;
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg p-4 rounded-4" style="max-width: 420px; width: 100%;">
        <div class="text-center mb-4">
            <img src="<?= htmlspecialchars($currentUser['profile_photo']) ?>" alt="profile_photo" class="rounded-circle shadow" width="100" height="100">
            <h4 class="mt-3 mb-0"><?= htmlspecialchars($currentUser['full_name']) ?></h4>
            <span class="badge bg-<?= $currentUser['role'] === 'admin' ? 'danger' : 'success' ?> mt-1">
                <?= htmlspecialchars($currentUser['role']) ?>
            </span>
        </div>

        <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item"><strong>Username:</strong> <?= htmlspecialchars($currentUser['username']) ?></li>
            <li class="list-group-item"><strong>Email:</strong> <?= htmlspecialchars($currentUser['email']) ?></li>
            <li class="list-group-item"><strong>Créé le:</strong> <?= htmlspecialchars($currentUser['created_at']) ?></li>
            <li class="list-group-item"><strong>Modifié:</strong> <?= isset($currentUser['updated_at']) ? htmlspecialchars($currentUser['updated_at']) : 'Non modifié' ?></li>
        </ul>

        <div class="d-flex justify-content-between">
            <a class="btn btn-outline-secondary" href="modifier.php">Modifier</a>
            <a class="btn btn-outline-danger" href="deconnexion.php">Déconnexion</a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
