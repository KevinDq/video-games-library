<?php
session_start();

function requireAuth()
{
    if (empty($_SESSION['user'])) {
        header('Location: /login');
        exit();
    }
}

require '../config/database.php';
require '../src/Router.php';
require '../src/Controller/ItemController.php';
require '../src/Controller/AuthController.php';
require '../src/Middleware/AuthMiddleware.php';
require '../src/Controller/CategoryController.php';


$router = new Router();

$router->get('/jeux', function () use ($pdo) {
    $controller = new ItemController($pdo);
    $controller->index();
});
$router->get('/jeu/:slug', function ($slug) use ($pdo) {
    $controller = new ItemController($pdo);
    $controller->show($slug);
});

$router->get('/admin/jeu/create', function () use ($pdo) {
    (new AuthMiddleware())->handle();
    (new ItemController($pdo))->create();
});

$router->post('/admin/jeu/create', function () use ($pdo) {
    (new AuthMiddleware())->handle();
    (new ItemController($pdo))->store();
});

$router->get('/admin/jeu/edit/:id', function ($id) use ($pdo) {
    (new AuthMiddleware())->handle();
    (new ItemController($pdo))->edit($id);
});

$router->post('/admin/jeu/edit/:id', function ($id) use ($pdo) {
    (new AuthMiddleware())->handle();
    (new ItemController($pdo))->update($id);
});

$router->post('/admin/jeu/delete/:id', function ($id) use ($pdo) {
    (new AuthMiddleware())->handle();
    (new ItemController($pdo))->delete($id);
});

$router->get('/login', function () use ($pdo) {
    (new AuthController($pdo))->login();
});

$router->post('/login', function () use ($pdo) {
    (new AuthController($pdo))->authenticate();
});

$router->get('/logout', function () use ($pdo) {
    (new AuthController($pdo))->logout();
});

$router->get('/admin/category/create', function () use ($pdo) {
    requireAuth();
    (new CategoryController($pdo))->create();
});

$router->post('/admin/category/create', function () use ($pdo) {
    requireAuth();
    (new CategoryController($pdo))->store();
});

$router->run();