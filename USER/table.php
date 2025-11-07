<?php
session_start();
require_once __DIR__ . "/../db/db.php";
require_once __DIR__ . "/user.php";
require_once('../navbar.php');


$db = (new Database())->getConnection();
$userModel = new User($db);

$currentUser = $_SESSION['user'] ?? null;
$users = $userModel->getAllUsers();

if (isset($_GET['search_id']) && is_numeric($_GET['search_id'])) {
    $searchId = intval($_GET['search_id']);
    $users = array_filter($users, function ($user) use ($searchId) {
        return $user['id'] == $searchId;
    });
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f0f2f5;
        }

        .container {
            margin-top: 100px;
            max-width: 1200px;
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }

        table img {
            border-radius: 50%;
            object-fit: cover;
            height: 60px;
            width: 60px;
        }

        .badge-admin {
            background-color: #dc3545;
        }

        .badge-user {
            background-color: #198754;
        }

        .form-select,
        .form-control {
            border-radius: 0.5rem;
        }

        .btn-primary {
            border-radius: 0.5rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card p-4">
            <h2 class="text-center mb-4">👥 Liste des utilisateurs</h2>

            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-info text-center">
                    <?= $_SESSION['message'];
                    unset($_SESSION['message']); ?>
                </div>
            <?php endif; ?>

            <form method="GET" class="mb-4 d-flex justify-content-center">
                <input type="number" name="search_id" class="form-control w-25 me-2" placeholder="🔍 Rechercher par ID"
                    value="<?= isset($_GET['search_id']) ? htmlspecialchars($_GET['search_id']) : '' ?>">
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Photo</th>
                            <th>Nom complet</th>
                            <th>Email</th>
                            <th>Nom d'utilisateur</th>
                            <th>Rôle</th>
                            <?php if ($currentUser && $currentUser['role'] === 'admin'): ?>
                                <th>Action</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody class="table-group-divider">
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td><?= htmlspecialchars($u['id']) ?></td>
                                <td><img src="<?= htmlspecialchars($u['profile_photo']) ?>" alt="profile_photo"></td>
                                <td><?= htmlspecialchars($u['full_name']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td>
                                    <span class="badge <?= $u['role'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                                        <?= htmlspecialchars($u['role']) ?>
                                    </span>
                                </td>
                                <?php if ($currentUser && ($currentUser['role'] === 'admin' || $currentUser['username'] === 'admin')): ?>
                                    <td>
                                        <?php if ($u['username'] === 'admin'): ?>
                                            <span class="text-muted">Intouchable</span>
                                        <?php elseif ($currentUser['username'] === 'admin' || ($currentUser['role'] === 'admin' && $u['role'] === 'user')): ?>
                                            <form method="POST" action="changer_role.php"
                                                class="d-flex justify-content-center align-items-center gap-2">
                                                <input type="hidden" name="user_id" value="<?= $u['id'] ?>">
                                                <select name="new_role" class="form-select form-select-sm w-auto">
                                                    <option value="admin" <?= $u['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                                    <option value="user" <?= $u['role'] == 'user' ? 'selected' : '' ?>>User</option>
                                                </select>
                                                <button type="submit" class="btn btn-sm btn-primary">Changer</button>
                                            </form>
                                        <?php else: ?>
                                            <span class="text-muted">Non autorisé</span>
                                        <?php endif; ?>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>