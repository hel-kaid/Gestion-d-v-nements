<?php
class Event
{
    private $db;

    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }

    public function create($data, $file, $userId)
    {
        if (empty($data['name']) || empty($data['location']) || empty($data['event_date'])) {
            return ['success' => false, 'message' => 'Nom, lieu et date sont obligatoires.'];
        }

        $name = trim($data['name']);
        $location = trim($data['location']);
        $event_date = $data['event_date'];
        $description = trim($data['description'] ?? '');
        $created_by = $userId;

        $image = null;
        if (isset($file['image']) && $file['image']['error'] === 0) {
            $image = uniqid() . '_' . basename($file['image']['name']);
            $uploadDir = __DIR__ . '/uploads/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $target = $uploadDir . $image;

            move_uploaded_file($file['image']['tmp_name'], $target);
        }

        $stmt = $this->db->prepare("INSERT INTO events (name, location, event_date, description, image, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        $success = $stmt->execute([$name, $location, $event_date, $description, $image, $created_by]);

        return $success ? ['success' => true, 'message' => 'Événement ajouté avec succès.'] :
            ['success' => false, 'message' => 'Erreur lors de l’ajout de l’événement.'];
    }

    public function update($id, $data, $file)
    {
        $event = $this->getById($id);
        if (!$event) {
            return ['success' => false, 'message' => 'Événement introuvable.'];
        }

        $name = trim($data['name']);
        $location = trim($data['location']);
        $event_date = $data['event_date'];
        $description = trim($data['description']);

        $image = $event['image'];
        $uploadDir = dirname(__DIR__) . '/events/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        if (isset($file['image']) && $file['image']['error'] === 0) {
            if (!empty($event['image'])) {
                $oldImagePath = $uploadDir . $event['image'];
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }
            $newFileName = uniqid() . '_' . basename($file['image']['name']);
            $target = $uploadDir . $newFileName;

            if (move_uploaded_file($file['image']['tmp_name'], $target)) {
                $image = $newFileName;
            } else {
                return ['success' => false, 'message' => 'Erreur lors de l’envoi de la nouvelle image.'];
            }
        }
        $stmt = $this->db->prepare("UPDATE events SET name = ?, location = ?, event_date = ?, description = ?, image = ? WHERE id = ?");
        $success = $stmt->execute([$name, $location, $event_date, $description, $image, $id]);

        return $success
            ? ['success' => true, 'message' => 'Événement modifié avec succès.']
            : ['success' => false, 'message' => 'Erreur lors de la modification.'];
    }



    public function delete($id)
    {
        $stmt = $this->db->prepare("DELETE FROM events WHERE id = ?");
        $success = $stmt->execute([$id]);

        return $success ? ['success' => true, 'message' => 'Événement supprimé.'] :
            ['success' => false, 'message' => 'Erreur lors de la suppression.'];
    }

    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT e.*, u.username FROM events e JOIN users u ON e.created_by = u.id ORDER BY e.event_date DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM events WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByUser($userId)
    {
        $stmt = $this->db->prepare("SELECT * FROM events WHERE created_by = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function searchByName($name)
    {
        $stmt = $this->db->prepare("SELECT * FROM events WHERE name LIKE ?");
        $searchTerm = '%' . $name . '%';
        $stmt->execute([$searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}
?>