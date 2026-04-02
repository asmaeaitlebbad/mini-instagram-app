<?php
require_once __DIR__ . '/../../core/Model.php';

class Comment extends Model {
    protected $table = 'comments';

    public function create($postId, $userId, $content) {
        $stmt = $this->db->prepare("
            INSERT INTO comments (post_id, user_id, content) 
            VALUES (:post_id, :user_id, :content)
        ");
        return $stmt->execute([
            'post_id' => $postId,
            'user_id' => $userId,
            'content' => $content
        ]);
    }

    public function getByPostId($postId) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.username, u.avatar 
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.post_id = :post_id
            ORDER BY c.created_at ASC
        ");
        $stmt->execute(['post_id' => $postId]);
        return $stmt->fetchAll();
    }

    public function isOwner($commentId, $userId) {
        $stmt = $this->db->prepare("SELECT id FROM comments WHERE id = :id AND user_id = :user_id");
        $stmt->execute(['id' => $commentId, 'user_id' => $userId]);
        return $stmt->fetch() !== false;
    }
}
?>
