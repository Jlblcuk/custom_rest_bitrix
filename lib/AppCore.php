<?php

namespace Custom\Rest;

use Slim\Factory\AppFactory;
use Slim\App;

class ApiCore
{
    const ROUTES_DIR = '/../routes/';

    /**
     * @var ApiCore|null
     */
    private static ?ApiCore $instance = null;

    /**
     * @var App
     */
    private App $app;

    private function __construct()
    {
        $app = AppFactory::create();
        $app->addRoutingMiddleware();
        $this->app = $app;
    }

    /**
     * @return ApiCore
     */
    public static function getInstance(): ApiCore
    {
        if (!self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * @param string $routesFile
     * @return $this
     */
    public function registerRoutes(): ApiCore
    {
        $directoryWithRoutes = __DIR__ . self::ROUTES_DIR;
        $files = scandir($directoryWithRoutes);
        foreach ($files as $file) {
            if ($file != "." && $file != "..") {
                $filePath = $directoryWithRoutes . $file;
                if (is_file($filePath)) {
                    require $filePath;
                }
            }
        }

        return $this;
    }

    /**
     * @return void
     */
    public function run(): void
    {
        $this->app->run();
    }

    /**
     * @return App
     */
    public function getApp(): App
    {
        return $this->app;
    }
}