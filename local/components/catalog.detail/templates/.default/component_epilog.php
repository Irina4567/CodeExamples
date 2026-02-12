<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Context;
use Example\Base\Component\Tools;
use Example\Shop\Event\UtmSource;
use Example\Shop\Configuration;
use Example\Shop\Component\Tools as ShopTools;
use Example\Base\Text\StringHelper;

$arResult['CURRENT_SIZE'] = Context::getCurrent()->getRequest()->get('offer');
$arResult['CURRENT_SIZE'] = (int) $arResult['CURRENT_SIZE'] == 0 ? $arResult['ID'] : $arResult['CURRENT_SIZE'];

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#SIZES_COMPONENT#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $GLOBALS['OFFERS'] = $APPLICATION->IncludeComponent(
            'example:catalog.sizes',
            'dismensions',
            [
                'PRODUCT_ID' => $arResult['ID'],
                'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                'DISPLAY_SIZES' => isset($arParams['DISPLAY_PROPERTIES']['SIZE']),
                'COMPONENT_TEMPLATE' => '',
                'TEMPLATE_PAGE' => '',
                'CACHE_TEMPLATE' => 'A',
                'CACHE_TYPE' => 'Y',
                'CACHE_TIME' => '36000000',
                'CUSTOM_INPUT_NAME' => 'size',
                'DISMEN_OFF' => $arResult['DISMEN_OFF'],
                'SIZE_MATCHING' => $arResult['SIZE_MATCHING'],
            ],
            false,
            ['HIDE_ICONS' => 'Y']
        );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL_POPUP'] = preg_replace_callback(
    '/#SIZES_COMPONENT#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $GLOBALS['OFFERS'] = $APPLICATION->IncludeComponent(
            'example:catalog.sizes',
            'dismensions',
            [
                'PRODUCT_ID' => $arResult['ID'],
                'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                'DISPLAY_SIZES' => isset($arParams['DISPLAY_PROPERTIES']['SIZE']),
                'COMPONENT_TEMPLATE' => '',
                'TEMPLATE_PAGE' => '',
                'CACHE_TEMPLATE' => 'A',
                'CACHE_TYPE' => 'Y',
                'CACHE_TIME' => '36000000',
                'CUSTOM_INPUT_NAME' => 'size_popup',
                'DISMEN_OFF' => $arResult['DISMEN_OFF'],
                'SIZE_MATCHING' => $arResult['SIZE_MATCHING'],
            ],
            false,
            ['HIDE_ICONS' => 'Y']
        );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL_POPUP']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#RETAILROCKET_BLOCK#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $offers = ShopTools::prepareOffers($GLOBALS['OFFERS']['ITEMS'][$arResult['ID']] ?? []);

        if(Tools::isNonEmptyArray($offers))
        {
            echo '<div data-retailrocket-markup-block="5eaaad8997a5250230f326ed" data-product-id="' . implode(',', $offers) . '" data-stock-id="' . \Example\Shop\Location::getLocation() . '"></div>';

            echo '<script>';
            foreach ($offers as $offer)
            {
                echo 'window.rrProducts.push('.$offer.');';
            }
            echo '</script>';

            //$APPLICATION->AddViewContent('RR_AFTER_DETAIL', '<div data-retailrocket-markup-block="5eaaad9197a5250230f326f0" data-product-id="' . implode(',', $offers) . '" data-stock-id="' . \Example\Shop\Location::getLocation() . '"></div>');
        }

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#DELIVERY_TAB#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $stores = $GLOBALS['OFFERS']['STORES'][$arResult['CURRENT_SIZE']];

        if(isset($stores[\Example\Shop\Configuration::getOnlineStoreId()]) && \Example\Shop\Configuration::isOnlineStoreEnabled())
        {
            echo '<a href="#delivery" class="tabbed-section__tab"><span class="tabbed-section__tab-label">Доставка</span></a>';
        }

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#REVIEWS_TAB#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();
        $reviews = new \Example\Shop\Component\Reviews\Base();
        echo '<a href="#reviews" class="tabbed-section__tab"><span class="tabbed-section__tab-label">
          Отзывы<span class="badge badge_size_xs">'.$reviews->getCount(['=PROPERTY_PRODUCT_ID' => $arResult['ID'], '=PROPERTY_STATUS_VALUE' => 'Опубликован']).'</span></span></a>';

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);


$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#REVIEWS_SECTION#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $request = Context::getCurrent()->getRequest()->toArray();
        $APPLICATION->IncludeComponent(
            "example:reviews.list",
            "",
            [
                "CACHE_TEMPLATE" => $arParams['CACHE_TEMPLATE'],
                "CACHE_TIME" => $arParams['CACHE_TIME'],
                "CACHE_TYPE" => $arParams['CACHE_TYPE'],
                "ELEMENT_ID" => $arResult['ID'],
                "IBLOCK_ID" => 'reviews',
                "IBLOCK_TYPE" => 'service',
                "PAGE_ELEMENT_COUNT" => 10,
                "SORT_BY1" => $request['sort'] == 'rate' ? 'PROPERTYSORT_RATE' : 'ID',
                "SORT_ORDER1" => 'DESC',
                "ONLY_PHOTOS" => $request['photo'],
                'PRODUCT_NAME' => $arResult['CARD_NAME']
            ],
            false
        );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#DELIVERY_SECTION#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $stores = $GLOBALS['OFFERS']['STORES'][$arResult['CURRENT_SIZE']];

        if(isset($stores[\Example\Shop\Configuration::getOnlineStoreId()]) && \Example\Shop\Configuration::isOnlineStoreEnabled())
        {
            $APPLICATION->IncludeComponent(
                'example:catalog.delivery',
                '',
                [
                    'DELIVERY' => $GLOBALS['DELIVERY'],
                    'COMPONENT_TEMPLATE' => '',
                    'TEMPLATE_PAGE' => '',
                    'CACHE_TEMPLATE' => 'Y',
                    'CACHE_TYPE' => 'A',
                    'CACHE_TIME' => '36000000'
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            );
        }

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#AVAILABILITY_TAB#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $stores = $GLOBALS['OFFERS']['STORES'][$arResult['CURRENT_SIZE']];

        if(isset($stores[\Example\Shop\Configuration::getOnlineStoreId()]))
        {
            unset($stores[\Example\Shop\Configuration::getOnlineStoreId()]);
        }

        $count = Tools::isNonEmptyArray($stores) ? count($stores) : 0;

        if ($count)
        {
            echo '<a href="#availability" class="tabbed-section__tab js-availability">
                  <span class="tabbed-section__tab-label">
                      Наличие в магазинах <span class="badge badge_size_xs">' . $count . '</span>
                  </span>
                </a>';
        }

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#RELATED_COMPONENT#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $APPLICATION->IncludeComponent(
            'example:catalog.detail.related',
            '',
            [
                'PRODUCT_ID' => $arResult['ID'],
                'RELATED' => $arResult['RELATED'],
                'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                'COMPONENT_TEMPLATE' => '',
                'TEMPLATE_PAGE' => '',
                'CACHE_TEMPLATE' => 'A',
                'CACHE_TYPE' => 'Y',
                'CACHE_TIME' => '36000000'
            ],
            false,
            ['HIDE_ICONS' => 'Y']
        );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#ACTIONS_COMPONENT#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $APPLICATION->IncludeComponent(
            'example:catalog.actions',
            'onlybutton',
            [
                'OFFERS' => $GLOBALS['OFFERS']['STORES'] ? $GLOBALS['OFFERS']['ITEMS'] : false,
                'IS_ENABLED' => \Example\Shop\Configuration::isOnlineStoreEnabled(),
                'SIZES' => $GLOBALS['OFFERS']['STORES'] ? $GLOBALS['OFFERS']['SIZES'] : [],
                'PRODUCT_ID' => $arResult['ID'],
                'PRODUCT_PRICE' => $arResult['PRICE_1'],
                'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                'COMPONENT_TEMPLATE' => '',
                'TEMPLATE_PAGE' => '',
                'CACHE_TEMPLATE' => 'A',
                'CACHE_TYPE' => 'N',
                'CACHE_TIME' => '36000000'
            ],
            false,
            ['HIDE_ICONS' => 'Y']
        );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL_POPUP'] = preg_replace_callback(
    '/#ACTIONS_COMPONENT#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $APPLICATION->IncludeComponent(
            'example:catalog.actions',
            'onlybutton',
            [
                'OFFERS' => $GLOBALS['OFFERS']['ITEMS'],
                'IS_ENABLED' => \Example\Shop\Configuration::isOnlineStoreEnabled(),
                'SIZES' => $GLOBALS['OFFERS']['STORES'] ? $GLOBALS['OFFERS']['SIZES'] : [],
                'PRODUCT_ID' => $arResult['ID'],
                'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                'COMPONENT_TEMPLATE' => '',
                'TEMPLATE_PAGE' => '',
                'CACHE_TEMPLATE' => 'A',
                'CACHE_TYPE' => 'N',
                'CACHE_TIME' => '36000000'
            ],
            false,
            ['HIDE_ICONS' => 'Y']
        );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL_POPUP']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#AVAILABILITY_SECTION#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;

        ob_start();

        $APPLICATION->IncludeComponent(
            'example:catalog.availability',
            '',
            [
                'STORES' => $GLOBALS['OFFERS']['STORES'],
                'OFFER_ID' => $arResult['CURRENT_SIZE'],
                'PRODUCT_ID' => $arResult['ID'],
                'GENDER' => $arResult['PROPERTIES']['GENDERS']['VALUE'] ?? '',
                'IBLOCK_ID' => $arParams['IBLOCK_ID'],
                'COMPONENT_TEMPLATE' => '',
                'TEMPLATE_PAGE' => '',
                'CACHE_TEMPLATE' => 'A',
                'CACHE_TYPE' => 'N',
                'CACHE_TIME' => '36000000'
            ],
            false,
            ['HIDE_ICONS' => 'Y']
        );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#FAVORITE_(\d+)#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($component)
    {
        global $APPLICATION;

        ob_start();

        if (\Example\Shop\Configuration::isFavoriteEnabled())
        {
            $APPLICATION->IncludeComponent(
                'example:catalog.like',
                'detail',
                [
                    'PRODUCT_ID' => $matches[1],
                    'COMPONENT_TEMPLATE' => '',
                    'TEMPLATE_PAGE' => '',
                    'CACHE_TEMPLATE' => 'A',
                    'CACHE_TYPE' => 'N',
                    'CACHE_TIME' => '36000000',
                    'LOGIN_BACK_URL' => $APPLICATION->GetCurPageParam(),
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            );
        }

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
        '/#BADGES_(\d+)#/ims' . BX_UTF_PCRE_MODIFIER,
        function ($matches) use ($component)
        {
            global $APPLICATION;
            
            ob_start();
            
           $APPLICATION->IncludeComponent(
                        'example:catalog.badges',
                        'detail',
                        [
                                'PRODUCT_ID' => $matches[1],
                                'COMPONENT_TEMPLATE' => '',
                                'TEMPLATE_PAGE' => '',
                                'CACHE_TEMPLATE' => 'A',
                                'CACHE_TYPE' => 'N',
                                'CACHE_TIME' => '36000000',
                                'LOGIN_BACK_URL' => $APPLICATION->GetCurPageParam(),
                        ],
                        false,
                        ['HIDE_ICONS' => 'Y']
           );
           
            return ob_get_clean();
        },
        $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#FAVORITE_(\d+)#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($component)
    {
        global $APPLICATION;

        ob_start();

        if (\Example\Shop\Configuration::isFavoriteEnabled())
        {
            $APPLICATION->IncludeComponent(
                'example:catalog.like',
                'detail',
                [
                    'PRODUCT_ID' => $matches[1],
                    'COMPONENT_TEMPLATE' => '',
                    'TEMPLATE_PAGE' => '',
                    'CACHE_TEMPLATE' => 'A',
                    'CACHE_TYPE' => 'N',
                    'CACHE_TIME' => '36000000',
                    'LOGIN_BACK_URL' => $APPLICATION->GetCurPageParam(),
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            );
        }

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL_POPUP'] = preg_replace_callback(
    '/#FAVORITE_(\d+)#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($component)
    {
        global $APPLICATION;

        ob_start();

        if (\Example\Shop\Configuration::isFavoriteEnabled())
        {
            $APPLICATION->IncludeComponent(
                'example:catalog.like',
                'detail',
                [
                    'PRODUCT_ID' => $matches[1],
                    'COMPONENT_TEMPLATE' => '',
                    'TEMPLATE_PAGE' => '',
                    'CACHE_TEMPLATE' => 'A',
                    'CACHE_TYPE' => 'N',
                    'CACHE_TIME' => '36000000',
                    'LOGIN_BACK_URL' => $APPLICATION->GetCurPageParam(),
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            );
        }

        return ob_get_clean();
    },
    $arResult['CACHED_TPL_POPUP']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#RATING_(\d+)#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($component, $arResult)
    {
        global $APPLICATION;

        ob_start();

        if (\Example\Shop\Configuration::isRatingEnabled())
        {
            $APPLICATION->IncludeComponent(
                'example:catalog.rating',
                '',
                [
                    'PRODUCT_ID' => $matches[1],
                    'PRODUCT_NAME' => $arResult['CARD_NAME'],
                    'COMPONENT_TEMPLATE' => '',
                    'TEMPLATE_PAGE' => '',
                    'CACHE_TEMPLATE' => 'A',
                    'CACHE_TYPE' => 'A',
                    'CACHE_TIME' => '36000000'
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            );
        }

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#SHOW_NOW_TIMES_TEXT#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($component, $arResult)
    {
        return 'Сейчас смотрят '. rand(7, 21) .' чел.';
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#HERO_PRODUCT_DETAIL_AFTER_BRAND#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($component, $arResult)
    {
        global $APPLICATION;

        ob_start();
            $APPLICATION->IncludeComponent(
                'example:main.hero.product.detail',
                '.default',
                [
                    'PRODUCT_ID' => $arResult['ID'],
                    'IBLOCK_CODE' =>'heroproductdetail',
                    'IBLOCK_TYPE' =>'service',
                    'COMPONENT_TEMPLATE' => '',
                    'TEMPLATE_PAGE' => '',
                    'CACHE_TEMPLATE' => 'A',
                    'CACHE_TYPE' => 'N',
                    'CACHE_TIME' => '36000000',
                    'SECTION_PRODUCT_LIST' => $arResult['SECTION_PRODUCT_LIST'],
                    'TYPE_LOCATION' => 'placement_after_brand'
                ],
                false,
                ['HIDE_ICONS' => 'Y']
            );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#HERO_PRODUCT_DETAIL_AFTER_DESCRIPTION#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($component, $arResult)
    {
        global $APPLICATION;

        ob_start();
        $APPLICATION->IncludeComponent(
            'example:main.hero.product.detail',
            '.default',
            [
                'PRODUCT_ID' => $arResult['ID'],
                'IBLOCK_CODE' =>'heroproductdetail',
                'IBLOCK_TYPE' =>'service',
                'COMPONENT_TEMPLATE' => '',
                'TEMPLATE_PAGE' => '',
                'CACHE_TEMPLATE' => 'A',
                'CACHE_TYPE' => 'N',
                'CACHE_TIME' => '36000000',
                'SECTION_PRODUCT_LIST' => $arResult['SECTION_PRODUCT_LIST'],
                'TYPE_LOCATION' => 'placement_after_description'
            ],
            false,
            ['HIDE_ICONS' => 'Y']
        );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#DELIVERY_INFO#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($component, $arResult)
    {
        global $APPLICATION;
        $allStores = $GLOBALS['OFFERS']['STORES'][$arResult['CURRENT_SIZE']];
        $offlineStores = $allStores;
        
        if (isset($offlineStores[Configuration::getOnlineStoreId()]))
        {
            unset($offlineStores[Configuration::getOnlineStoreId()]);
        }
        
        $countOfflineStores = Tools::isNonEmptyArray($offlineStores) ? count($offlineStores) : 0;
        $countAllStores = Tools::isNonEmptyArray($allStores) ? count($allStores) : 0;

        $text = $countOfflineStores . ' ' . StringHelper::getNumericCase($countOfflineStores,
                'магазина', 'магазина', 'магазинов', 'магазинов');
        
        ob_start();
        $APPLICATION->IncludeComponent(
            'example:catalog.delivery.info',
            '',
            [
                'COMPONENT_TEMPLATE' => '',
                'TEMPLATE_PAGE' => '',
                'CACHE_TEMPLATE' => 'A',
                'CACHE_TYPE' => 'A',
                'CACHE_TIME' => '36000000',
                'PRODUCT_ID' => $arResult['ID'],
                'OFFER_ID' => $arResult['CURRENT_SIZE'],
                'COUNT_OFFLINE_STORES' => $text,
                'AVAILABLE_IN_STORE' => $countAllStores,
                'LIST_OFFLINE_STORES' => $offlineStores
            ],
            false,
            ['HIDE_ICONS' => 'Y']
        );

        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);



$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#FAST_ORDER#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($component, $arResult)
    {
        global $APPLICATION;
       
        ob_start();
        $APPLICATION->IncludeComponent(
                'example:fast.order',
                '',
                [
                        'USER_ID' => \Example\Base\Globals::getUser()->GetID(),
                        'PRODUCT_ID' => $arResult['ID'],
                        'COMPONENT_TEMPLATE' => '',
                        'TEMPLATE_PAGE' => '',
                        'CACHE_TEMPLATE' => 'A',
                        'CACHE_TYPE' => 'A',
                        'CACHE_TIME' => '36000000',
                ],
                false,
                ['HIDE_ICONS' => 'Y']
        );
        
        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
);

$arResult['CACHED_TPL'] = preg_replace_callback(
    '/#AVAILABILITY#/ims' . BX_UTF_PCRE_MODIFIER,
    function ($matches) use ($arResult, $arParams)
    {
        global $APPLICATION;
        
        ob_start();
        
        $stores = $GLOBALS['OFFERS']['STORES'];
        
        if (Tools::isNonEmptyArray($stores))
        {
            echo '<link itemprop="availability" href="http://schema.org/InStock">';
        }
        else
        {
            echo '<link itemprop="availability" href="http://schema.org/OutOfStock">';
        }
        
        return ob_get_clean();
    },
    $arResult['CACHED_TPL']
    );

$APPLICATION->AddViewContent('AFTER-FOOTER_CATALOG-DETAIL', $arResult['CACHED_TPL_POPUP']);
echo $arResult['CACHED_TPL'];
