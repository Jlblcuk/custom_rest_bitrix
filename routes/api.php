<?php

use Custom\Rest\Controllers\ExampleController;
use Slim\Routing\RouteCollectorProxy;
use Custom\Rest\ApiCore;

$app = ApiCore::getInstance()->getApp();

/**
 * Прописываем роуты:
 */
$app->group('/api', function (RouteCollectorProxy $group) {
    $group->map(['GET'], '/test', function ($request, $response, array $args) {
        return (new ExampleController())->getElements($response);
    });
});