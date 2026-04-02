<?php
require_once __DIR__ . '/../../core/Model.php';

class Like extends Model {
    protected $table = 'likes';

    public function toggle($postId, $userId) {
        if ($this->hasLiked($postId, $userId)) {
            return $this->unlike($postId, $userId);
        } else {
            return $this->like($postId, $userId);
        }
    }

    public function like($postId, $userId) {
        $stmt = $this->db->prepare("
            INSERT INTO likes (post_id, user_id) VALUES (:post_id, :user_id)
        ");
        try {
            return $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
        } catch (PDOException $e) {
            return false;
        }
    }

    public function unlike($postId, $userId) {
        $stmt = $this->db->prepare("
            DELETE FROM likes WHERE post_id = :post_id AND user_id = :user_id
        ");
        return $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
    }

    public function hasLiked($postId, $userId) {
        $stmt = $this->db->prepare("
            SELECT id FROM likes WHERE post_id = :post_id AND user_id = :user_id
        ");
        $stmt->execute(['post_id' => $postId, 'user_id' => $userId]);
        return $stmt->fetch() !== false;
    }

    public function getCount($postId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as count FROM likes WHERE post_id = :post_id");
        $stmt->execute(['post_id' => $postId]);
        return $stmt->fetch()['count'];
    }
}
?>
