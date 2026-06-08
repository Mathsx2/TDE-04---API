<?php

require_once __DIR__ . '/../controller/FilmeController.php';

$controller = new FilmeController();

$app->get('/filmes', function ($request, $response) use ($controller) {
    return $controller->listar($request, $response);
});

$app->get('/filmes/{id}', function ($request, $response, $args) use ($controller) {
    return $controller->buscarPorId($request, $response, $args);
});

$app->post('/filmes', function ($request, $response) use ($controller) {
    return $controller->salvar($request, $response);
});

$app->put('/filmes/{id}', function ($request, $response, $args) use ($controller) {
    return $controller->atualizar($request, $response, $args);
});

$app->delete('/filmes/{id}', function ($request, $response, $args) use ($controller) {
    return $controller->deletar($request, $response, $args);
});