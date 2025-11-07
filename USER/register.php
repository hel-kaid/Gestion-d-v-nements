<?php
session_start();
require_once __DIR__ . "/../db/db.php";
require_once __DIR__ . "/user.php";
$db = (new Database())->getConnection();
$user = new User($db);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $user->register($_POST);
    if ($result["success"]) {
        header('Location: /projet/index.php');
        exit();
    } else {
        $error = $result['message'];
    }
} ?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Gestion d'Événements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-success">

    <div class="container-fluid vh-100 d-flex align-items-center justify-content-center">
        <div class="row w-100 justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus display-4 text-success"></i>
                            <h3 class="mt-3 mb-1">Inscription</h3>
                            <p class="text-muted">Créez votre compte</p>
                        </div>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div><?= htmlspecialchars($error) ?></div>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="fullname" class="form-label fw-bold">
                                    <i class="bi bi-person me-1"></i>Nom complet
                                </label>
                                <input type="text" class="form-control form-control-lg" id="fullname" name="fullname"
                                    placeholder="Entrez votre nom complet" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">
                                    <i class="bi bi-envelope me-1"></i>Email
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email"
                                    placeholder="Entrez votre email" required>
                            </div>

                            <div class="mb-3">
                                <label for="username" class="form-label fw-bold">
                                    <i class="bi bi-at me-1"></i>Nom d'utilisateur
                                </label>
                                <input type="text" class="form-control form-control-lg" id="username" name="username"
                                    placeholder="Choisissez un nom d'utilisateur" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">
                                    <i class="bi bi-lock me-1"></i>Mot de passe
                                </label>
                                <input type="password" class="form-control form-control-lg" id="password"
                                    name="password" placeholder="Créez un mot de passe" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-person-check me-2"></i>S'inscrire
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted">Déjà un compte ?</p>
                            <a href="login.php" class="btn btn-outline-success">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>