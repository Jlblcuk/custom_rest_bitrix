<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\EventManager;

Loc::loadMessages(__FILE__);

class custom_rest extends CModule
{
    public $MODULE_ID = 'custom.rest';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('CUSTOM_REST_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('CUSTOM_REST_MODULE_DESC');
    }

    /**
     * @return void
     */
    public function DoInstall()
    {
        RegisterModule($this->MODULE_ID);

        $eventManager = EventManager::getInstance();
        $eventManager->registerEventHandler(
            'main',
            'OnPageStart',
            $this->MODULE_ID,
            'Custom\Rest\Router',
            'registerRoutes'
        );
    }

    /**
     * @return void
     */
    public function DoUninstall()
    {
        $eventManager = EventManager::getInstance();
        $eventManager->unRegisterEventHandler(
            'main',
            'OnPageStart',
            $this->MODULE_ID,
            'Custom\Rest\Router',
            'registerRoutes'
        );

        UnRegisterModule($this->MODULE_ID);
    }
}