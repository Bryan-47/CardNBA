<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\User;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class AdminController extends Controller
{
    public function index(Request $request, Response $response): Response
    {
        return $this->render($response, 'admin', ['users' => User::findAll()]);
    }
}
