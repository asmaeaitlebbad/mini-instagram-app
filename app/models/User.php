<?php
require_once __DIR__ . '/../../core/Model.php';

class User extends Model {
    protected $table = 'users';

    public function create($username, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("
            INSERT INTO users (username, email, password) 
            VALUES (:username, :email, :password)
        ");
        return $stmt->execute([
            'username' => $username,
            'email' => $email,
            'password' => $hashedPassword
        ]);
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function findByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        return $stmt->fetch();
    }

    public function authenticate($email, $password) {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function updateProfile($id, $bio, $avatar = null) {
        if ($avatar) {
            $stmt = $this->db->prepare("
                UPDATE users SET bio = :bio, avatar = :avatar WHERE id = :id
            ");
            return $stmt->execute(['id' => $id, 'bio' => $bio, 'avatar' => $avatar]);
        } else {
            $stmt = $this->db->prepare("UPDATE users SET bio = :bio WHERE id = :id");
            return $stmt->execute(['id' => $id, 'bio' => $bio]);
        }
    }

    public function getPostsCount($userId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM posts WHERE user_id = :user_id");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetch()['count'];
    }
}
?>
