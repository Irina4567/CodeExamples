<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;

Loc::loadLanguageFile(__FILE__);

class doronichi_api extends CModule
{
    public $MODULE_ID = 'example.api';

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('EXAMPLE_API_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('EXAMPLE_API_MODULE_DESCRIPTION');
        $this->PARTNER_NAME = Loc::getMessage('EXAMPLE_API_PARTNER_NAME');
        $this->PARTNER_URI = Loc::getMessage('EXAMPLE_API_PARTNER_URI');
    }

    function DoInstall()
    {
        ModuleManager::registerModule($this->MODULE_ID);
    }

    function DoUninstall()
    {
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }
}