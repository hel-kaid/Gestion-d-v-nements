<?php
session_start();
require_once __DIR__ . "/../db/db.php";
require_once __DIR__ . "/event.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    die("Accès refusé.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $db = (new Database())->getConnection();
    $event = new Event($db);

    $result = $event->delete($_POST['id']);
    header("Location: events_liste.php");
    exit();
} else {
    echo "Requête invalide.";
}
?>