<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/Post.php';
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../models/Like.php';

class PostController extends Controller {
    private $postModel;
    private $commentModel;
    private $likeModel;

    public function __construct() {
        $this->postModel = new Post();
        $this->commentModel = new Comment();
        $this->likeModel = new Like();
    }

    public function index() {
        $this->requireLogin();
        $posts = $this->postModel->getAllWithUsers();
        
        foreach ($posts as &$post) {
            $post['comments'] = $this->commentModel->getByPostId($post['id']);
            $post['is_liked'] = $this->likeModel->hasLiked($post['id'], $_SESSION['user_id']);
            $post['is_owner'] = $post['user_id'] == $_SESSION['user_id'];
        }
        
        $this->view('post/index', ['posts' => $posts]);
    }

    public function showCreate() {
        $this->requireLogin();
        $this->view('post/create', ['error' => null]);
    }

    public function create() {
        $this->requireLogin();
        
        $description = filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS);
        
        if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $this->view('post/create', ['error' => 'Veuillez sélectionner une image']);
            return;
        }

        $file = $_FILES['image'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB

        if (!in_array($file['type'], $allowedTypes)) {
            $this->view('post/create', ['error' => 'Type de fichier non autorisé']);
            return;
        }

        if ($file['size'] > $maxSize) {
            $this->view('post/create', ['error' => 'L\'image ne doit pas dépasser 5MB']);
            return;
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $uploadPath = __DIR__ . '/../../public/uploads/' . $filename;

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            if ($this->postModel->create($_SESSION['user_id'], $filename, $description)) {
                $this->redirect('/');
            } else {
                unlink($uploadPath);
                $this->view('post/create', ['error' => 'Erreur lors de la création du post']);
            }
        } else {
            $this->view('post/create', ['error' => 'Erreur lors de l\'upload de l\'image']);
        }
    }

    public function delete($id) {
        $this->requireLogin();
        
        if ($this->postModel->isOwner($id, $_SESSION['user_id'])) {
            $post = $this->postModel->findById($id);
            if ($post) {
                $imagePath = __DIR__ . '/../../public/uploads/' . $post['image'];
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                $this->postModel->delete($id);
            }
        }
        
        $this->redirect('/');
    }

    public function like($id) {
        $this->requireLogin();
        $this->likeModel->toggle($id, $_SESSION['user_id']);
        $this->redirect('/');
    }

    public function comment($id) {
        $this->requireLogin();
        
        $content = filter_input(INPUT_POST, 'content', FILTER_SANITIZE_SPECIAL_CHARS);
        
        if (!empty($content) && strlen($content) <= 500) {
            $this->commentModel->create($id, $_SESSION['user_id'], $content);
        }
        
        $this->redirect('/');
    }

    public function deleteComment($postId, $commentId) {
        $this->requireLogin();
        
        if ($this->commentModel->isOwner($commentId, $_SESSION['user_id'])) {
            $this->commentModel->delete($commentId);
        }
        
        $this->redirect('/');
    }
}
?>
