<?php
session_start();
require_once __DIR__ . "/../db/db.php";
require_once __DIR__ . "/event.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Accès refusé.");
}

$db = (new Database())->getConnection();
$event = new Event($db);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $event->create($_POST, $_FILES, $_SESSION['user']['id']);
    if ($result['success']) {
        header('Location: events_liste.php');
        exit();
    } else {
        $error = $result['message'];
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un événement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-gradient bg-primary text-white text-center py-4">
                        <h3 class="mb-0">
                            <i class="bi bi-plus-circle me-2"></i>Ajouter un événement
                        </h3>
                    </div>
                    <div class="card-body p-5">

                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <div><?= htmlspecialchars($error) ?></div>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label fw-bold">
                                        <i class="bi bi-calendar-event me-1"></i>Nom de l'événement
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="name" name="name"
                                        placeholder="Entrez le nom de l'événement" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="location" class="form-label fw-bold">
                                        <i class="bi bi-geo-alt me-1"></i>Lieu
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="location"
                                        name="location" placeholder="Entrez le lieu" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="event_date" class="form-label fw-bold">
                                    <i class="bi bi-clock me-1"></i>Date et heure
                                </label>
                                <input type="datetime-local" class="form-control form-control-lg" id="event_date"
                                    name="event_date" required>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-bold">
                                    <i class="bi bi-card-text me-1"></i>Description
                                </label>
                                <textarea class="form-control" id="description" name="description" rows="5"
                                    placeholder="Décrivez votre événement..."></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="image" class="form-label fw-bold">
                                    <i class="bi bi-image me-1"></i>Image de l'événement
                                </label>
                                <input type="file" class="form-control form-control-lg" id="image" name="image"
                                    accept="image/*">
                                <div class="form-text">Formats acceptés: JPG, PNG, GIF (max 5MB)</div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="bi bi-check-circle me-2"></i>Créer l'événement
                                </button>
                                <a href="events_liste.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Retour à la liste
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>

</html>