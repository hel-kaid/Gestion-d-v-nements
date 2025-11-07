<?php
session_start();
require_once __DIR__ . "/../db/db.php";

require_once __DIR__ . "/user.php";

$db = (new Database())->getConnection();
$user = new User($db);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $result = $user->login($username, $password);
    if ($result['success']) {
        if (strtolower($result['user']['username']) === 'admin') {
            $result['user']['role'] = 'admin';
        } else {
            $result['user']['role'] = "user";
        }
        $_SESSION['user'] = [
            'id' => $result['user']['id'],
            'full_name' => $result['user']['full_name'],
            'email' => $result['user']['email'],
            'username' => $result['user']['username'],
            'role' => $result['user']['role'],
            'profile_photo' => $result['user']['profile_photo'],
            'created_at' => $result['user']["created_at"],
            'updated_at' => $result['user']["updated_at"]
        ];
        if (!isset($_SESSION['user'])) {
            die("Aucune session utilisateur trouvée.");
        }
        header("Location: /projet/index.php");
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
    <title>Connexion - Gestion d'Événements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-primary">

    <div class="container-fluid vh-100 d-flex align-items-center justify-content-center">
        <div class="row w-100 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-calendar-event display-4 text-primary"></i>
                            <h3 class="mt-3 mb-1">Connexion</h3>
                            <p class="text-muted">Accédez à votre compte</p>
                        </div>

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div><?= htmlspecialchars($error) ?></div>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label fw-bold">
                                    <i class="bi bi-person me-1"></i>Nom d'utilisateur
                                </label>
                                <input type="text" class="form-control form-control-lg" id="username" name="username"
                                    placeholder="Entrez votre nom d'utilisateur" required>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-bold">
                                    <i class="bi bi-lock me-1"></i>Mot de passe
                                </label>
                                <input type="password" class="form-control form-control-lg" id="password"
                                    name="password" placeholder="Entrez votre mot de passe" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <p class="text-muted">Pas encore de compte ?</p>
                            <a href="register.php" class="btn btn-outline-primary">
                                <i class="bi bi-person-plus me-2"></i>Créer un compte
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>