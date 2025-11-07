<?php
session_start();
require_once __DIR__ . "/../db/db.php";
require_once __DIR__ . "/registration.php";

if (!isset($_SESSION['user'])) {
    die("Non autorisé.");
}

$eventId = $_POST['event_id'] ?? null;
$userId = $_SESSION['user']['id'];

$registration = new Registration((new Database())->getConnection());
$registration->unregister($userId, $eventId);

header('Location: events.php');
exit;
?>