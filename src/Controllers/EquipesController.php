<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\Equipe;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final class EquipesController extends Controller
{
    public function getAllEquipes(Request $request, Response $response): Response
    {
        return $this->render($response, 'equipes/liste', ['equipes' => Equipe::findAll()]);
    }

    public function getEquipeById(Request $request, Response $response, array $args): Response
    {
        $equipe = Equipe::findById((int) $args['id']);

        if ($equipe === null) {
            return $this->render($response->withStatus(404), 'equipes/introuvable');
        }

        return $this->render($response, 'equipes/detail', ['equipe' => $equipe]);
    }
}
