<?php

require_once __DIR__ . '/vendor/autoload.php';

use Slim\Factory\AppFactory;

$app = AppFactory::create();

// Middleware para parsear JSON no body das requisições
$app->addBodyParsingMiddleware();

// Middleware de erros (exibe detalhes em desenvolvimento)
$app->addErrorMiddleware(true, true, true);

// Registra as rotas de filmes
require_once __DIR__ . '/routes/filmes.php';

$app->run();