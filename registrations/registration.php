<?php
class Registration
{
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function isRegistered($userId, $eventId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM registrations WHERE user_id = ? AND event_id = ?");
        $stmt->execute([$userId, $eventId]);
        return $stmt->fetchColumn() > 0;
    }

    public function register($userId, $eventId)
    {

        $stmt = $this->db->prepare("SELECT event_date FROM events WHERE id = ?");
        $stmt->execute([$eventId]);
        $event = $stmt->fetch();

        if (!$event || strtotime($event['event_date']) < time()) {
            return ['success' => false, 'message' => "Événement expiré."];
        }

        try {
            $stmt = $this->db->prepare("INSERT INTO registrations (user_id, event_id) VALUES (?, ?)");
            $stmt->execute([$userId, $eventId]);
            return ['success' => true];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => "Déjà inscrit ou erreur."];
        }
    }

    public function unregister($userId, $eventId)
    {
        $stmt = $this->db->prepare("DELETE FROM registrations WHERE user_id = ? AND event_id = ?");
        return $stmt->execute([$userId, $eventId]);
    }

    public function countByEvent($eventId)
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM registrations WHERE event_id = ?");
        $stmt->execute([$eventId]);
        return $stmt->fetchColumn();
    }
}
