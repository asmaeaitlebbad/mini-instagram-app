<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Post.php';

class ProfileController extends Controller {
    private $userModel;
    private $postModel;

    public function __construct() {
        $this->userModel = new User();
        $this->postModel = new Post();
    }

    public function show($username = null) {
        $this->requireLogin();
        
        if ($username === null) {
            $username = $_SESSION['username'];
        }
        
        $user = $this->userModel->findByUsername($username);
        
        if (!$user) {
            $this->redirect('/');
            return;
        }
        
        $posts = $this->postModel->getByUserId($user['id']);
        $postsCount = count($posts);
        $isOwner = $user['id'] == $_SESSION['user_id'];
        
        $this->view('profile/show', [
            'user' => $user,
            'posts' => $posts,
            'postsCount' => $postsCount,
            'isOwner' => $isOwner
        ]);
    }

    public function update() {
        $this->requireLogin();
        
        $bio = filter_input(INPUT_POST, 'bio', FILTER_SANITIZE_SPECIAL_CHARS);
        $avatar = null;

        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['avatar'];
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 2 * 1024 * 1024; // 2MB

            if (in_array($file['type'], $allowedTypes) && $file['size'] <= $maxSize) {
                $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $extension;
                $uploadPath = __DIR__ . '/../../public/uploads/' . $filename;

                if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                    // Delete old avatar
                    $user = $this->userModel->findById($_SESSION['user_id']);
                    if ($user['avatar']) {
                        $oldPath = __DIR__ . '/../../public/uploads/' . $user['avatar'];
                        if (file_exists($oldPath)) {
                            unlink($oldPath);
                        }
                    }
                    $avatar = $filename;
                }
            }
        }

        $this->userModel->updateProfile($_SESSION['user_id'], $bio, $avatar);
        $this->redirect('/profile');
    }
}
?>
