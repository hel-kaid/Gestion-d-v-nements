<?php
class User
{
    private $db;

    public function __construct(PDO $pdo)
    {
        $this->db = $pdo;
    }
    public function register($data)
    {
        if (!isset($data['fullname'], $data['email'], $data['username'], $data['password']) || empty($data['fullname']) || empty($data['email']) || empty($data['username']) || empty($data['password'])) {
            return ['success' => false, 'message' => 'Tous les champs sont obligatoires.'];
        }
        $fullname = trim($data['fullname']);
        $email = trim($data['email']);
        $username = trim($data['username']);
        $password = $data['password'];
        $role = 'user';
        date_default_timezone_set('Africa/Casablanca');
        $created_at = date('Y-m-d H:i:s');
        $updated_at = date('Y-m-d H:i:s');
        $avatar = "https://ui-avatars.com/api/?name=" . urlencode($fullname);
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Nom d\'utilisateur ou email déjà utilisé.'];
        }
        $stmt = $this->db->prepare("INSERT INTO users (full_name, email, username, password, role,profile_photo,created_at,updated_at) VALUES (?, ?, ?, ?, ? ,? ,? ,?)");
        $success = $stmt->execute([$fullname, $email, $username, $hash, $role, $avatar, $created_at, $updated_at]);
        return $success ? ['success' => true, 'message' => 'Inscription réussie.'] : ['success' => false, 'message' => 'Erreur lors de l\'inscription.'];
    }


    public function login($username, $password)
    {
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Identifiants requis.'];
        }

        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            if ($user['username'] === "admin") {
                $stmt = $this->db->prepare("UPDATE users SET role = 'admin' WHERE username = 'admin';");
                $stmt->execute([]);
                $user['role'] = 'admin';
                $_SESSION['current_user'] = $user;
            }
            return ['success' => true, 'user' => $user];
        } else {
            return ['success' => false, 'message' => 'Nom d\'utilisateur ou mot de passe incorrect.'];
        }
    }

    public function modifier($data)
    {
        $id = $data['id'];
        $fullname = trim($data['full_name']);
        $email = trim($data['email']);
        $username = trim($data['username']);
        $stmt = $this->db->prepare("SELECT id FROM users WHERE (username = ? OR email = ?) AND id != ?");
        $stmt->execute([$username, $email, $id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            return ['success' => false, 'message' => 'Email ou nom d\'utilisateur déjà utilisé par un autre compte.'];
        }
        $stmt = $this->db->prepare("UPDATE users SET full_name = ?, email = ?, username = ? WHERE id = ?");
        $success = $stmt->execute([$fullname, $email, $username, $id]);

        if (!$success) {
            $errorInfo = $stmt->errorInfo();
            return ['success' => false, 'message' => 'Erreur SQL : ' . $errorInfo[2]];
        }

        return ['success' => true, 'message' => 'Profil modifié avec succès.'];
    }
    public function getUserById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function getAllUsers()
    {
        $stmt = $this->db->prepare("SELECT * FROM users");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function changerRole($userId, $newRole)
    {
        $stmt = $this->db->prepare("UPDATE users SET role = ? WHERE id = ?");
        return $stmt->execute([$newRole, $userId]);
    }
}
?>