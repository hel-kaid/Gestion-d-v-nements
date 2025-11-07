<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
  <title>Gestion d'Événements</title>
</head>

<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container-fluid">
      <a class="navbar-brand" href="index.php">Event</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="adminNavbar">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link" href="/projet/index.php">🏠 Home</a></li>
          <li class="nav-item"><a class="nav-link" href="/projet/registrations/events.php">📅 Events</a></li>
          <?php if (isset($_SESSION['user'])) { ?>
            <li class="nav-item"><a class="nav-link" href="/projet/USER/profile.php">👤 Profile</a></li>
          <?php } else { ?>
            <li class="nav-item"><a class="nav-link text-light" href="/projet/USER/login.php">🔐 Se connecter</a></li>
          <?php } ?>
          <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin'): ?>
            <li class="nav-item"><a class="nav-link text-warning" href="/projet/events/events_liste.php">⚙️ Gestion Événement</a>
            </li>
            <li class="nav-item"><a class="nav-link text-danger" href="/projet/USER/table.php">👥 Utilisateurs</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

</body>

</html>