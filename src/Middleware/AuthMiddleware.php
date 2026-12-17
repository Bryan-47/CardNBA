<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Models\User;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as SlimResponse;

final class AuthMiddleware implements MiddlewareInterface
{
    public function process(Request $request, Handler $handler): Response
    {
        if (empty($_SESSION['user_id'])) {
            return $this->redirectToLogin();
        }

        $user = User::findById((int) $_SESSION['user_id']);

        if ($user === null) {
            $_SESSION = [];

            return $this->redirectToLogin();
        }

        $request = $request->withAttribute('user', $user);

        return $handler->handle($request);
    }

    private function redirectToLogin(): Response
    {
        $response = new SlimResponse();

        return $response
            ->withHeader('Location', '/login')
            ->withStatus(302);
    }
}
