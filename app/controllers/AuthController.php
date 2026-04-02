<?php
require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function showLogin() {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        $this->view('auth/login', ['error' => null]);
    }

    public function login() {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $this->view('auth/login', ['error' => 'Veuillez remplir tous les champs']);
            return;
        }

        $user = $this->userModel->authenticate($email, $password);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $this->redirect('/');
        } else {
            $this->view('auth/login', ['error' => 'Email ou mot de passe incorrect']);
        }
    }

    public function showRegister() {
        if ($this->isLoggedIn()) {
            $this->redirect('/');
        }
        $this->view('auth/register', ['error' => null]);
    }

    public function register() {
        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            $this->view('auth/register', ['error' => 'Veuillez remplir tous les champs']);
            return;
        }

        if (strlen($username) < 3 || strlen($username) > 50) {
            $this->view('auth/register', ['error' => 'Le nom d\'utilisateur doit contenir entre 3 et 50 caractères']);
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('auth/register', ['error' => 'Email invalide']);
            return;
        }

        if (strlen($password) < 6) {
            $this->view('auth/register', ['error' => 'Le mot de passe doit contenir au moins 6 caractères']);
            return;
        }

        if ($password !== $confirmPassword) {
            $this->view('auth/register', ['error' => 'Les mots de passe ne correspondent pas']);
            return;
        }

        if ($this->userModel->findByUsername($username)) {
            $this->view('auth/register', ['error' => 'Ce nom d\'utilisateur est déjà pris']);
            return;
        }

        if ($this->userModel->findByEmail($email)) {
            $this->view('auth/register', ['error' => 'Cet email est déjà utilisé']);
            return;
        }

        if ($this->userModel->create($username, $email, $password)) {
            $user = $this->userModel->findByEmail($email);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $this->redirect('/');
        } else {
            $this->view('auth/register', ['error' => 'Erreur lors de l\'inscription']);
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/auth/login');
    }
}
?>
