<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#BREADCRUMB_COMPONENT#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arParams)
    {
        global $APPLICATION;

        ob_start();

        $APPLICATION->IncludeComponent(
            'bitrix:breadcrumb',
            'textpage',
            [
                'START_FROM' => '0',
                'PATH' => '',
                'SITE_ID' => SITE_ID
            ],
            false,
            ['HIDE_ICONS' => 'Y']
        );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

echo $arResult['CACHED_TPL'];