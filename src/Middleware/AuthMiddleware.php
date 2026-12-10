<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Services\AuthService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as SlimResponse;

final class AuthMiddleware implements MiddlewareInterface
{
    public function __construct(private readonly AuthService $auth)
    {
    }

    public function process(Request $request, Handler $handler): Response
    {
        $user = $this->auth->currentUser();

        if ($user === null) {
            if ($this->auth->isLoggedIn()) {
                $this->auth->logout();
            }

            return (new SlimResponse())->withStatus(302)->withHeader('Location', '/login');
        }

        return $handler->handle($request->withAttribute('user', $user));
    }
}
