<?php
session_start();
require_once __DIR__ . "/../db/db.php";
require_once __DIR__ . "/event.php";
require_once('../navbar.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Accès refusé.");
}

$db = (new Database())->getConnection();
$event = new Event($db);

// Traitement de la recherche par ID
$search_id = isset($_GET['search_id']) ? intval($_GET['search_id']) : null;

if ($search_id) {
    $eventData = $event->getById($search_id);
    $events = $eventData ? [$eventData] : [];
} else {
    $events = $event->getAll();
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des événements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-gradient bg-primary text-white py-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h3 class="mb-0">
                                <i class="bi bi-calendar-check me-2"></i>Liste des événements
                            </h3>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="create.php" class="btn btn-light btn-lg">
                                    <i class="bi bi-plus-circle me-2"></i>Ajouter un événement
                                </a>
                                <form method="GET" class="d-flex" style="max-width: 250px;">
                                    <input type="number" name="search_id"
                                        value="<?= isset($_GET['search_id']) ? htmlspecialchars($_GET['search_id']) : '' ?>"
                                        class="form-control me-2" placeholder="Rechercher par ID" required>
                                    <button type="submit" class="btn btn-light">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="py-3"><i class="bi bi-calendar-event me-2"></i>id</th>
                                        <th class="py-3"><i class="bi bi-calendar-event me-2"></i>Nom</th>
                                        <th class="py-3"><i class="bi bi-geo-alt me-2"></i>Lieu</th>
                                        <th class="py-3"><i class="bi bi-clock me-2"></i>Date</th>
                                        <th class="py-3 text-center"><i class="bi bi-image me-2"></i>Image</th>
                                        <th class="py-3 text-center"><i class="bi bi-gear me-2"></i>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($events as $e): ?>
                                        <tr class="align-middle">
                                            <td class="fw-bold"><?= htmlspecialchars($e['id']) ?></td>
                                            <td class="fw-bold"><?= htmlspecialchars($e['name']) ?></td>
                                            <td><i
                                                    class="bi bi-geo-alt-fill text-danger me-1"></i><?= htmlspecialchars($e['location']) ?>
                                            </td>
                                            <td><i
                                                    class="bi bi-calendar3 text-primary me-1"></i><?= htmlspecialchars($e['event_date']) ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($e['image']): ?>
                                                    <img src="/projet/events/uploads/<?= htmlspecialchars($e['image']) ?>"
                                                        alt="Événement" class="img-thumbnail rounded-circle" width="60"
                                                        height="60">
                                                <?php else: ?>
                                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                                        style="width: 60px; height: 60px;">
                                                        <i class="bi bi-image text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <a href="modifier.php?id=<?= $e['id'] ?>"
                                                        class="btn btn-outline-primary btn-sm">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <form method="POST" action="supprimer.php" class="d-inline"
                                                        onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet événement ?');">
                                                        <input type="hidden" name="id" value="<?= $e['id'] ?>">
                                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <?php if (empty($events)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="bi bi-calendar-x display-1 d-block mb-3"></i>
                                                    <h5>Aucun événement trouvé</h5>
                                                    <p>Commencez par créer votre premier événement ou vérifiez l’ID
                                                        recherché.</p>
                                                    <a href="create.php" class="btn btn-primary">
                                                        <i class="bi bi-plus-circle me-2"></i>Créer un événement
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</body>

</html>