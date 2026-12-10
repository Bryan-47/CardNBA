<?php

declare(strict_types=1);

namespace App\Middleware;

use App\Models\User;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\Psr7\Response as SlimResponse;

final class RoleMiddleware implements MiddlewareInterface
{
    public function __construct(private readonly array $roles)
    {
    }

    public function process(Request $request, Handler $handler): Response
    {
        $user = $request->getAttribute('user');

        if (!$user instanceof User || !$user->hasRole($this->roles)) {
            $response = new SlimResponse(403);
            $response->getBody()->write('<h1>403 - Accès interdit</h1><p><a href="/">Retour</a></p>');

            return $response;
        }

        return $handler->handle($request);
    }
}
