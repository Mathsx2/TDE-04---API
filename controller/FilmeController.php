<?php

require_once __DIR__ . '/../model/Filme.php';
require_once __DIR__ . '/../dao/FilmeDAO.php';

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class FilmeController {

    public function listar(Request $request, Response $response): Response {
        $dao = new FilmeDAO();
        $filmes = $dao->listar();
        $dados = array_map(fn($f) => $f->toArray(), $filmes);
        $response->getBody()->write(json_encode($dados));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

    public function buscarPorId(Request $request, Response $response, array $args): Response {
        $dao = new FilmeDAO();
        $filme = $dao->buscarPorId($args['id']);
        if (!$filme) {
            $response->getBody()->write(json_encode(['erro' => 'Filme não encontrado']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }
        $response->getBody()->write(json_encode($filme->toArray()));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

    public function salvar(Request $request, Response $response): Response {
        $dados = $request->getParsedBody();
        $nome  = $dados['nome'] ?? '';
        if (empty($nome)) {
            $response->getBody()->write(json_encode(['erro' => 'O campo nome é obrigatório']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
        $filme = new Filme($nome);
        $dao   = new FilmeDAO();
        $filmeSalvo = $dao->salvar($filme);
        $response->getBody()->write(json_encode($filmeSalvo->toArray()));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(201);
    }

    public function atualizar(Request $request, Response $response, array $args): Response {
        $dao   = new FilmeDAO();
        $filme = $dao->buscarPorId($args['id']);
        if (!$filme) {
            $response->getBody()->write(json_encode(['erro' => 'Filme não encontrado']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }
        $dados = $request->getParsedBody();
        $nome  = $dados['nome'] ?? '';
        if (empty($nome)) {
            $response->getBody()->write(json_encode(['erro' => 'O campo nome é obrigatório']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(400);
        }
        $filme->setNome($nome);
        $dao->atualizar($filme);
        $response->getBody()->write(json_encode($filme->toArray()));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }

    public function deletar(Request $request, Response $response, array $args): Response {
        $dao   = new FilmeDAO();
        $filme = $dao->buscarPorId($args['id']);
        if (!$filme) {
            $response->getBody()->write(json_encode(['erro' => 'Filme não encontrado']));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(404);
        }
        $dao->deletar($args['id']);
        $response->getBody()->write(json_encode(['mensagem' => 'Filme deletado com sucesso']));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(200);
    }
}