<?php

namespace Custom\Rest;

use Bitrix\Main\Application;
use Bitrix\Main\Context;
use Throwable;

class Router
{
    const ROUTES_DIR = '/../routes/';

    /**
     * @return void
     */
    public static function registerRoutes()
    {
        $request = Context::getCurrent()->getRequest();
        $requestUri = $request->getRequestUri();

        try {
            if (strpos($requestUri, '/api/') === 0) {
                $api = ApiCore::getInstance();
                $api->registerRoutes();
                $api->run();
                Application::getInstance()->terminate();
            }
        } catch (\Throwable $e) {
            self::sendErrorResponse($e);
        }
    }

    /**
     * @param Throwable $e
     * @return void
     */
    private static function sendErrorResponse(Throwable $e)
    {
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode([
            'error' => [
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
            ]
        ]);
        Application::getInstance()->terminate();
    }
}