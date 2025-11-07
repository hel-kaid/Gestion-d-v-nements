<?php
session_start();
require_once __DIR__ . "/../db/db.php";

require_once __DIR__ . "/user.php";

$db = (new Database())->getConnection();
$user = new User($db);
$userId = $_SESSION['user']['id'] ?? null;
$userData = null;
if ($userId) {
    $userData = $user->getUserById($userId);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $user->modifier($_POST);
    if ($result["success"]) {
        $userData = $user->getUserById($userId);
        $_SESSION['user']['full_name'] = $userData['full_name'];
        $_SESSION['user']['email'] = $userData['email'];
        $_SESSION['user']['username'] = $userData['username'];
        $_SESSION['user']['updated_at'] = $userData['updated_at'];
        header('Location: profile.php');
        exit();
    } else {
        $error = $result['message'];
    }
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: linear-gradient(135deg, #74ebd5, #9face6);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        font-family: 'Segoe UI', sans-serif;
    }

    .glass-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border-radius: 20px;
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
        padding: 30px;
        max-width: 450px;
        width: 100%;
    }

    label {
        font-weight: 500;
    }

    .btn-primary {
        background-color: #5a67d8;
        border: none;
    }

    .btn-primary:hover {
        background-color: #434190;
    }

    h4 {
        color: #ffffff;
        text-shadow: 1px 1px 2px #000;
    }
</style>

<div class="glass-card text-white">
    <h4 class="text-center mb-4">Modifier mes informations</h4>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $userId ?>">

        <div class="mb-3">
            <label class="form-label">Nom complet</label>
            <input name="full_name" class="form-control" placeholder="Nom complet" required
                value="<?= htmlspecialchars($userData['full_name'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input name="email" type="email" class="form-control" placeholder="Email" required
                value="<?= htmlspecialchars($userData['email'] ?? '') ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Nom d'utilisateur</label>
            <input name="username" class="form-control" placeholder="Nom d'utilisateur" required
                value="<?= htmlspecialchars($userData['username'] ?? '') ?>">
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Modifier</button>
        </div>
    </form>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger mt-3 text-center">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
</div>
