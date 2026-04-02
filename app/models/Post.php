<?php
require_once __DIR__ . '/../../core/Model.php';

class Post extends Model {
    protected $table = 'posts';

    public function create($userId, $image, $description) {
        $stmt = $this->db->prepare("
            INSERT INTO posts (user_id, image, description) 
            VALUES (:user_id, :image, :description)
        ");
        return $stmt->execute([
            'user_id' => $userId,
            'image' => $image,
            'description' => $description
        ]);
    }

    public function getAllWithUsers() {
        $stmt = $this->db->query("
            SELECT p.*, u.username, u.avatar,
                   (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as likes_count,
                   (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comments_count
            FROM posts p
            JOIN users u ON p.user_id = u.id
            ORDER BY p.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function getByUserId($userId) {
        $stmt = $this->db->prepare("
            SELECT p.*, u.username, u.avatar,
                   (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as likes_count
            FROM posts p
            JOIN users u ON p.user_id = u.id
            WHERE p.user_id = :user_id
            ORDER BY p.created_at DESC
        ");
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function update($id, $description) {
        $stmt = $this->db->prepare("UPDATE posts SET description = :description WHERE id = :id");
        return $stmt->execute(['id' => $id, 'description' => $description]);
    }

    public function isOwner($postId, $userId) {
        $stmt = $this->db->prepare("SELECT id FROM posts WHERE id = :id AND user_id = :user_id");
        $stmt->execute(['id' => $postId, 'user_id' => $userId]);
        return $stmt->fetch() !== false;
    }
}
?>
