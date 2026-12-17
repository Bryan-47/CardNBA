<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\EquipesController;
use App\Controllers\HomeController;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Models\User;
use App\Services\AuthService;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function (App $app): void {
    $auth = new AuthService();

    $authController    = new AuthController($auth);
    $homeController    = new HomeController($auth);
    $equipesController = new EquipesController($auth);
    $adminController   = new AdminController($auth);

    $app->get('/', [$homeController, 'index']);
    $app->get('/login', [$authController, 'showLogin']);
    $app->post('/login', [$authController, 'login']);
    $app->get('/signup', [$authController, 'showSignup']);
    $app->post('/signup', [$authController, 'signup']);
    $app->post('/logout', [$authController, 'logout']);

    $app->group('', function (RouteCollectorProxy $group) use ($equipesController, $adminController): void {
        $group->get('/equipes', [$equipesController, 'getAllEquipes']);
        $group->get('/equipes/{id}', [$equipesController, 'getEquipeById']);

        $group->get('/admin', [$adminController, 'index'])
            ->add(new RoleMiddleware([User::ADMIN]));
    })->add(AuthMiddleware::class);
};
