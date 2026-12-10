<?php

declare(strict_types=1);

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Models\User;
use App\Services\AuthService;
use Slim\App;
use Slim\Routing\RouteCollectorProxy;

return function (App $app): void {
    $auth = new AuthService();

    $authController  = new AuthController($auth);
    $homeController  = new HomeController($auth);
    $adminController = new AdminController($auth);

    $app->get('/login', [$authController, 'showLogin']);
    $app->post('/login', [$authController, 'login']);
    $app->get('/signup', [$authController, 'showSignup']);
    $app->post('/signup', [$authController, 'signup']);

    $app->group('', function (RouteCollectorProxy $group) use ($authController, $homeController, $adminController): void {
        $group->get('/', [$homeController, 'index']);
        $group->post('/logout', [$authController, 'logout']);

        $group->get('/admin', [$adminController, 'index'])
            ->add(new RoleMiddleware([User::ADMIN]));
    })->add(new AuthMiddleware($auth));
};
