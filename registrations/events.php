<?php
session_start();
require_once __DIR__ . "/../db/db.php";
require_once __DIR__ . "/../events/event.php";
require_once __DIR__ . "/registration.php";
require_once('../navbar.php');

$db = (new Database())->getConnection();
$eventModel = new Event($db);
$registrationModel = new Registration($db);

$user = $_SESSION['user'] ?? null;

// Gestion de la recherche par nom
$search = isset($_GET['search']) ? trim($_GET['search']) : null;

if ($search) {
    $events = $eventModel->searchByName($search);
} else {
    $events = $eventModel->getAll();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Événements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-4">
        <h2 class="text-center mb-4">Événements</h2>

        <!-- Formulaire de recherche -->
        <form method="GET" class="d-flex justify-content-center mb-4">
            <input class="form-control me-2 w-50" type="search" name="search"
                placeholder="Rechercher un événement par nom" value="<?= htmlspecialchars($search ?? '') ?>">
            <button class="btn btn-outline-primary" type="submit">Rechercher</button>
        </form>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php if (!empty($events)): ?>
                <?php foreach ($events as $event): ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <?php if ($event['image']): ?>
                                <img src="/projet/events/uploads/<?= htmlspecialchars($event['image']) ?>" class="card-img-top"
                                    alt="Image événement">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($event['name']) ?></h5>
                                <p class="card-text">
                                    📍 <?= htmlspecialchars($event['location']) ?><br>
                                    📅 <?= date('d/m/Y H:i', strtotime($event['event_date'])) ?><br>
                                    👥 Inscrits : <?= $registrationModel->countByEvent($event['id']) ?>
                                </p>
                                <?php if (strtotime($event['event_date']) < time()): ?>
                                    <span class="badge bg-secondary">Événement terminé</span>
                                <?php elseif ($user): ?>
                                    <?php if ($registrationModel->isRegistered($user['id'], $event['id'])): ?>
                                        <form method="POST" action="desinscrire.php" class="mt-2">
                                            <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                                            <button class="btn btn-outline-danger w-100" type="submit">Se désinscrire</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST" action="inscrire.php" class="mt-2">
                                            <input type="hidden" name="event_id" value="<?= $event['id'] ?>">
                                            <button class="btn btn-primary w-100" type="submit">S'inscrire</button>
                                        </form>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <div class="alert alert-warning mt-2">Connectez-vous pour vous inscrire.</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">
                        Aucun événement trouvé<?= $search ? ' pour "' . htmlspecialchars($search) . '"' : '' ?>.
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>