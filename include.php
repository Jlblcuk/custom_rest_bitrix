<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    die();
}

use Bitrix\Main\Loader;

require "vendor/autoload.php";

Loader::registerAutoLoadClasses('custom.rest', [
    /**
     * НЕ УБИРАТЬ отсюда:
     */
    'Custom\Rest\ApiCore' => '/lib/ApiCore.php',
    'Custom\Rest\Router' => '/lib/Router.php',

    /**
     * Подключаем свои классы-контроллеры из директории controllers:
     */
    'Custom\Rest\Controllers\BaseController' => 'lib/Controllers/BaseController.php',
    'Custom\Rest\Controllers\ExampleController' => 'lib/Controllers/ExampleController.php',

    /**
     * Подключаем Exception-классы:
     */
    'Custom\Rest\Exceptions\ExampleException' => 'lib/Exceptions/ExampleException.php',
]);