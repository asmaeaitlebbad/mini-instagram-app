<?php
declare(strict_types=1);

session_start();

/**
 * BASE_PATH = chemin URL du dossier /public
 * Ex: /projet-de-session/public
 */
$basePath = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
define('BASE_PATH', $basePath);

/**
 * APP_ROOT = chemin disque vers la racine du projet (dossier qui contient app/, core/, config/, public/)
 */
define('APP_ROOT', dirname(__DIR__));

require_once APP_ROOT . '/core/Router.php';
require_once APP_ROOT . '/app/controllers/HomeController.php';
require_once APP_ROOT . '/app/controllers/AuthController.php';
require_once APP_ROOT . '/app/controllers/PostController.php';
require_once APP_ROOT . '/app/controllers/ProfileController.php';

$router = new Router();
$router->setBasePath(BASE_PATH);

// ================= HOME ROUTE =================
$router->get('/home', function () {
    (new HomeController())->index();
});

// ================= AUTH ROUTES =================
$router->get('/auth/login', function () {
    (new AuthController())->showLogin();
});

$router->post('/auth/login', function () {
    (new AuthController())->login();
});

$router->get('/auth/register', function () {
    (new AuthController())->showRegister();
});

$router->post('/auth/register', function () {
    (new AuthController())->register();
});

$router->get('/auth/logout', function () {
    (new AuthController())->logout();
});

// ================= POST ROUTES =================
$router->get('/', function () {
    (new PostController())->index();
});

$router->get('/post/create', function () {
    (new PostController())->showCreate();
});

$router->post('/post/create', function () {
    (new PostController())->create();
});

$router->post('/post/delete/{id}', function (string $id) {
    (new PostController())->delete($id);
});

$router->post('/post/like/{id}', function (string $id) {
    (new PostController())->like($id);
});

$router->post('/post/comment/{id}', function (string $id) {
    (new PostController())->comment($id);
});

$router->post('/post/comment/delete/{postId}/{commentId}', function (string $postId, string $commentId) {
    (new PostController())->deleteComment($postId, $commentId);
});

// ================= PROFILE ROUTES =================
$router->get('/profile', function () {
    (new ProfileController())->show();
});

$router->get('/profile/{username}', function (string $username) {
    (new ProfileController())->show($username);
});

$router->post('/profile/update', function () {
    (new ProfileController())->update();
});

// Dispatch
$router->dispatch();