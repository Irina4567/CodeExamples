<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Catalog\CatalogViewedProductTable;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Loader;
use Bitrix\Sale\Fuser;
use Bitrix\Main\Application;
use Bitrix\Main\Type\Collection;
use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ObjectNotFoundException;
use Example\Shop\Cache\Basket;
use Example\Shop\Cache\Managed;
use Example\Base\Component\Base;
use Example\Base\Component\Parameters;
use Example\Base\Component\Tools;
use Example\Base\Helpers\Image;
use Example\Shop\Cache\Property;
use Example\Shop\Cache\Section;
use Example\Shop\Component\Catalog\Element;
use Example\Shop\Configuration;
use Example\Shop\Cache\SpecificationsProduct;
use Bitrix\Iblock\PropertyEnumerationTable;
use Example\Shop\Cache\Construction;
use Example\Shop\Cache\ColorsMain;
use Example\Base\Configuration as BaseConfiguration;
use Example\Shop\Component\ProductActions;

class ExampleCatalogDetailComponent extends Base
{
    use Managed;

    const SECTIONS_SHOW_WIDTH_LENGTH = [
        'accessories/shawls',
        'accessories/tippet',
        'accessories/straps',
        'accessories/bags',
        'accessories/scarves',
        'accessories/backpacks',
        'accessories/wallets'
    ];

    const SECTION_UMBRELLAS = 'accessories/umbrellas';

    const CONSTRUCTIONS_ACCESSORIES_DISPLAY_SIZE = [
        'dozhdevik-dlya-obuvi'
    ];

    const SIZE_MATCHING_LIST = [
        'Большемерит' => 1,
        'Маломерит' => -1
    ];

    public function onPrepareComponentParams($params)
    {
        $params = parent::onPrepareComponentParams($params);

        Parameters::parseIblockSettings($params);

        $params['DISPLAY_PROPERTIES']  = Property::getInstance()->getDisplayProperties($params['SECTION_ID'] ?: 0);
        $params['ONLINE_PAY_DISCOUNT'] = (int) \Bitrix\Main\Config\Option::get('example.shop', 'pay_online_discount');
        $params['ONLINE_PAY_LINK']     =       \Bitrix\Main\Config\Option::get('example.shop', 'pay_online_link');
        Tools::parseInt($params['CUSTOM_INPUT_NAME'], 'size');
        Tools::parseInt($params['SHOW_PROPERTIES_COUNT'], 5);

        $params['SITE_URL'] = 'https://' . Configuration::getServerName();
        $params['ENABLE_USAGE_BONUSES'] = Configuration::enableBonusesUsage();

        return $params;
    }

    protected function processComponentResult(array $params = [], array $result = []): array
    {
        if($params['CODE'] && $params['IBLOCK_ID'])
        {
            $cache = Application::getInstance()->getTaggedCache();
            $cache->registerTag('iblock_id_' . $params['IBLOCK_ID']);
            $constructionsList = Construction::getInstance()->getCollection();
            $colorList = ColorsMain::getInstance()->getCollection();

            $result = ElementTable::query()
                ->setSelect([
                    "ID",
                    "NAME",
                    "CODE",
                    "XML_ID",
                    "PREVIEW_PICTURE",
                    "PREVIEW_TEXT",
                    "IBLOCK_SECTION_ID",
                    "DATE_CREATE"
                ])
                ->addSelect('IBLOCK.DETAIL_PAGE_URL', 'DETAIL_PAGE_URL')
                ->addSelect('IBLOCK.CANONICAL_PAGE_URL', 'CANONICAL_PAGE_URL')
                ->where('CODE', '=', $params['CODE'])
                ->where('IBLOCK_ID', $params['IBLOCK_ID'])
                ->where('ACTIVE', true)
                ->where('WF_STATUS_ID', 1)
                ->whereNull('WF_PARENT_ELEMENT_ID')
                ->exec()
                ->fetch();
        }

        if ($result['ID'])
        {
            $cache = Section::getInstance();
            $cachedCollection = $cache->getCollection();
            $sectionProductList = [];

            $priceCollection = \Bitrix\Catalog\PriceTable::query()
                ->addSelect('ID')
                ->addSelect('PRODUCT_ID')
                ->addSelect('CATALOG_GROUP_ID')
                ->addSelect('PRICE')
                ->where('PRODUCT_ID', $result['ID'])
                ->fetchCollection();

            foreach ($priceCollection as $price)
            {
                $result['PRICE_' . $price->getCatalogGroupId()] = $price->getPrice();
            }

            $result['DOLYAME_PRICE'] = floor($result['PRICE_1'] / 4);
            $result['DOLYAME_PRICE_FORMATTED'] = \CCurrencyLang::CurrencyFormat($result['DOLYAME_PRICE'], 'RUB');
            $result['DOLYAME_LAST_PRICE'] = round($result['PRICE_1'] - $result['DOLYAME_PRICE'] * 3, 2);
            $result['DOLYAME_LAST_PRICE_FORMATTED'] = \CCurrencyLang::CurrencyFormat($result['DOLYAME_LAST_PRICE'], 'RUB');

            $this->setResultCacheKeys(['DOLYAME_PRICE_FORMATTED']);

            $result = Element::normalize($result);
            $result = Element::getProperties($params['IBLOCK_ID'], $result, false);

            $ipropValues = new \Bitrix\Iblock\InheritedProperty\ElementValues($params['IBLOCK_ID'], $result['ID']);
            $result['IPROPERTY_VALUES'] = $ipropValues->getValues();
            
            $allSpecificationsProduct = SpecificationsProduct::getInstance()->getCollection();
            $chain = CIBlockSection::GetNavChain($result['IBLOCK_ID'], $result['IBLOCK_SECTION_ID'], ['ID']);

            while ($section = $chain->Fetch())
            {
                $sectionProductList[] = $section;
            }

            $sectionProductList = array_reverse($sectionProductList);
            
            $result['SECTION_PRODUCT_LIST'] = [];

            foreach ($allSpecificationsProduct as $id => $specificationProduct)
            {
                foreach ($sectionProductList as $key => $sectionProduct)
                {
                    $currentSection = $cachedCollection[$sectionProduct['ID']] ?? [];

                    if (!in_array($currentSection['ID'], $result['SECTION_PRODUCT_LIST']))
                    {
                        $result['SECTION_PRODUCT_LIST'][] = $currentSection['ID'];
                    }

                    // Если нашли список свойств для показа в текущем разделе - выводим его.
                    // Иначе - идем выше по дереву разделов.
                    if (Tools::isNonEmptyArray($currentSection) && Tools::isNonEmptyArray($currentSection['UF_SPECIFICATIONS']))
                    {
                        foreach ($currentSection['UF_SPECIFICATIONS'] as $specificationId)
                        {
                            if ($id == $specificationId)
                            {
                                $result['SHOW_PROPERTIES'][] = $specificationProduct['XML_ID'];
                            }
                        }
                        break;
                    }
                }
            }

            $this->setResultCacheKeys(['SECTION_PRODUCT_LIST']);

            if (!Tools::isNonEmptyArray($result['SHOW_PROPERTIES']))
            {

                $result['SHOW_PROPERTIES'] = [
                    'ARTICLE',
                    'BRANDS',
                    'SEASONS',
                    'COLORS',
                    'GENDERS',
                    'TYPES',
                    'HEEL_HEIGHT',
                    'TOP_HEIGHT',
                    'SHAFT_COVERAGE',
                    'MATERIAL_TOP_1',
                    'MATERIAL_TOP_2',
                    'MATERIAL_LINING_1',
                    'MATERIAL_LINING_2',
                    'MATERIAL_SOLE',
                    'MATERIAL_INSOLE',
                    'CLASP_TYPE',
                    'MANUFACTURING_REGION',
                    'FULLNESS'
                ];
            }


            $values = [];
            foreach ($result['PROPERTIES'] as $key => $property)
            {
                if(in_array($key, $result['SHOW_PROPERTIES']))
                {
                    if(Tools::isNonEmptyArray($property['VALUE']))
                    {
                        $values += $property['VALUE'];
                    }
                    elseif(!empty($property['VALUE']))
                    {
                        $values[] = $property['VALUE'];
                    }
                }
            }


            if($values)
            {
                Collection::normalizeArrayValuesByInt($values);

                $iterator = ElementTable::query()
                    ->addSelect('ID')
                    ->addSelect('CODE')
                    ->addSelect('IBLOCK_ID')
                    ->addSelect('NAME')
                    ->addSelect('DETAIL_TEXT')
                    ->addSelect('IBLOCK.DETAIL_PAGE_URL', 'DETAIL_URL')
                    ->addSelect('IBLOCK.CODE', 'IBLOCK_CODE')
                    ->whereIn('ID', $values)
                    ->exec();

                foreach ($iterator as $item)
                {
                    $result['VALUES'][$item['ID']] = $item;
                }
            }

            if($result['VALUES'][$result['PROPERTIES']['BRANDS']['VALUE']])
            {
                $brandId = $result['PROPERTIES']['BRANDS']['VALUE'];
                $result['VALUES'][$brandId]['PROPERTIES'] = [];
                $result['VALUES'][$brandId] = Element::getProperties( $result['VALUES'][$brandId]['IBLOCK_ID'],  $result['VALUES'][$brandId], false);
                if (!empty($result['VALUES'][$brandId]['PROPERTIES']['CARD_TEXT']['~VALUE']['TEXT']))
                {
                    $result['VALUES'][$brandId]['TEXT'] = $result['VALUES'][$brandId]['PROPERTIES']['CARD_TEXT']['~VALUE']['TEXT'];
                }
                else
                {
                    $result['VALUES'][$brandId]['TEXT'] = $result['VALUES'][$brandId]['DETAIL_TEXT'];
                }

                $result['VALUES'][$brandId]['URL'] = \CComponentEngine::MakePathFromTemplate(
                    $result['VALUES'][$brandId]['DETAIL_URL'],
                    [
                        'IBLOCK_CODE' => $result['VALUES'][$brandId]['IBLOCK_CODE'],
                        'CODE' => $result['VALUES'][$brandId]['CODE']
                    ]
                );
            }
            
            if ($result['PROPERTIES']['PHOTOS']['VALUE'])
            {
                $bigPhotos = Image::resizeMulti($result['PROPERTIES']['PHOTOS']['VALUE'], 1472, 1472);
                $smallPhotos = Image::resizeMulti($result['PROPERTIES']['PHOTOS']['VALUE'], 64, 64);

                foreach ($result['PROPERTIES']['PHOTOS']['VALUE'] as $photoId)
                {
                    if ($bigPhotos[$photoId])
                    {
                        $result['PHOTOS'][$photoId] = $bigPhotos[$photoId];
                    }

                    if ($smallPhotos[$photoId])
                    {
                        $result['THUMBNAILS'][$photoId] = $smallPhotos[$photoId];
                    }
                }
            }
            
            if (!empty($result['PROPERTIES']['COLORS_MAIN']['VALUE']))
            {
                $result['PROPERTIES']['COLORS_MAIN']['VALUE'] = $colorList[$result['PROPERTIES']['COLORS_MAIN']['VALUE']]['NAME'];
            }

            if (Tools::isNonEmptyArray($result['PROPERTIES']['VIDEO_EXTRA']['VALUE']) &&
                Tools::isNonEmptyArray($result['THUMBNAILS']))
            {
              reset($result['THUMBNAILS']);
              foreach ($result['PROPERTIES']['VIDEO_EXTRA']['VALUE'] as $videoKey => $videoValue)
              {

                  $result['VIDEO_EXTRA'][$videoKey] = [
                      'value' => $videoValue,
                      'path' => CFile::GetPath($videoValue),
                      'poster' => current($result['THUMBNAILS'])['RESIZE']['SRC'],
                  ];

                  next($result['THUMBNAILS']);
              }
            }

            if (!empty($result['PROPERTIES']['VIDEO']['VALUE']))
            {
                $result['PROPERTIES']['VIDEO']['VALUE'] = [
                    'value' => $result['PROPERTIES']['VIDEO']['VALUE'],
                    'path' => CFile::GetPath($result['PROPERTIES']['VIDEO']['VALUE'])
                ];
            }

            if($result['IBLOCK_SECTION_ID'])
            {
                $section = $cache->getByPrimary($result['IBLOCK_SECTION_ID']);

                foreach ($section['PATH'] as $id)
                {
                    $result['PATH'][] = $cache->getByPrimary($id);
                }
            }

            $result['CARD_NAME'] = $result['PROPERTIES']['CATALOG_NAME']['VALUE'] ? $result['PROPERTIES']['CATALOG_NAME']['VALUE'] : $result['NAME'];
            $result['CARD_NAME'].= ' ' . $result['PROPERTIES']['ARTICLE']['VALUE'];

            if ($brandId)
            {
                $result['CARD_NAME_SHORT'] = trim(str_replace($result['VALUES'][$brandId]['NAME'], '', $result['PROPERTIES']['CATALOG_NAME']['VALUE']));
            }

            $skuList = \CCatalogSKU::getOffersList($result['ID'], $result['IBLOCK_ID'], [], ['ID']);
            if ($skuList[$result['ID']])
            {
                $result['DISMENSIONS'] = \Bitrix\Catalog\ProductTable::query()
                    ->setSelect(['WIDTH', 'HEIGHT', 'LENGTH'])
                    ->setFilter(['ID' => array_keys($skuList[$result['ID']]), '!WIDTH' => false, '!HEIGHT' => false, '!LENGTH' => false])
                    ->exec()->fetch();
            }

            if ($result['PROPERTIES']['MODEL']['VALUE'])
            {
                $iterator = \CIBlockElement::GetList([], [
                    'IBLOCK_ID' => $params['IBLOCK_ID'],
                    '!PREVIEW_PICTURE' => false,
                    'ACTIVE' => 'Y',
                    'PROPERTY_MODEL' => $result['PROPERTIES']['MODEL']['VALUE'],
                    'PROPERTY_BRANDS' => $result['PROPERTIES']['BRANDS']['VALUE']
                ], false, false, ['ID']);
                while ($ob = $iterator->Fetch())
                {
                    $result['RELATED'][] = $ob['ID'];
                }
            }

            $similarIblock = 'similarity';
            Tools::parseIblockId($similarIblock, 'references');

            if ($result['PROPERTIES']['SIMILARITY_3']['VALUE'] && $similarIblock)
            {
                $elementName = ElementTable::query()
                                   ->addSelect('NAME')
                                   ->where('ID', $result['PROPERTIES']['SIMILARITY_3']['VALUE'])
                                   ->exec()->fetch()['NAME'];

                if ($elementName)
                {
                    $elementName = explode(' ', $elementName);
                    array_pop($elementName);
                    $count = Tools::isNonEmptyArray($elementName) ? count($elementName) : 0;
                    if ($count > 1)
                    {
                        $elementName = implode(' ', $elementName);
                        $iterator = ElementTable::query()
                            ->addSelect('ID')
                            ->whereLike('NAME', $elementName . '%')
                            ->where('IBLOCK_ID', $similarIblock)
                            ->exec()->fetchAll();

                        foreach($iterator as $relatedItem)
                        {
                            $result['RELATED'][] = $relatedItem['ID'];
                        }
                    }
                }
            }

            if (Tools::isNonEmptyArray($result['RELATED']))
            {
                $result['RELATED'] = array_unique($result['RELATED']);
            }

            if (($result['PATH'][0]['CODE'] === 'accessories') && ($result['PATH'][1]['CODE'] !== 'insoles') &&
                !in_array($constructionsList[$result['PROPERTIES']['CONSTRUCTION']['VALUE']]['CODE'], self::CONSTRUCTIONS_ACCESSORIES_DISPLAY_SIZE))
            {
                $result['DISMEN_OFF'] = true;
            }

            $result['SIZE_MATCHING'] = !empty($result['PROPERTIES']['SIZE_MATCHING']['VALUE']) ?
                    self::SIZE_MATCHING_LIST[$result['PROPERTIES']['SIZE_MATCHING']['VALUE']] : 0;
        }
        else
        {
            $this->abortResultCache();
            Tools::process404('', true, true, true);
        }

        return $result;
    }

    protected function processAfterResult(array $params = [], array $result = []): array
    {
        if ($result['ID'] > 0)
        {
            $browserTitle = Collection::firstNotEmpty(
                $result['IPROPERTY_VALUES'], 'ELEMENT_META_TITLE',
                $result['PROPERTIES']['CATALOG_NAME'], 'VALUE',
                $result, 'NAME'
            );

            $this->getApplication()->SetPageProperty('title', $browserTitle);

            $pageTitle = Collection::firstNotEmpty(
                $result['IPROPERTY_VALUES'], 'ELEMENT_PAGE_TITLE',
                $result['PROPERTIES']['CATALOG_NAME'], 'VALUE',
                $result, 'NAME'
            );

            if ($pageTitle)
            {
                $this->getApplication()->SetTitle($pageTitle);
                $this->getApplication()->SetPageProperty('og:title', $pageTitle);
            }

            if ($result['IPROPERTY_VALUES']['ELEMENT_META_KEYWORDS'])
            {
                $this->getApplication()->SetPageProperty('keywords', $result['IPROPERTY_VALUES']['ELEMENT_META_KEYWORDS']);
            }

            if ($result['IPROPERTY_VALUES']['ELEMENT_META_DESCRIPTION'])
            {
                $this->getApplication()->SetPageProperty('description', $result['IPROPERTY_VALUES']['ELEMENT_META_DESCRIPTION']);
                $this->getApplication()->SetPageProperty('og:description', $result['IPROPERTY_VALUES']['ELEMENT_META_DESCRIPTION']);
            }

            if ($result['CANONICAL_PAGE_URL'])
            {
                $this->getApplication()->SetPageProperty('og:url', $result['CANONICAL_PAGE_URL']);
            }

            $this->getApplication()->SetPageProperty('og:type', 'article');

            foreach ($result['PATH'] as $item)
            {
                $this->getApplication()->AddChainItem($item['NAME'], $item['SECTION_PAGE_URL']);
            }

            if ($result['PROPERTIES']['ARTICLE']['VALUE'])
            {
                $this->getApplication()->AddChainItem('Арт. ' . $result['PROPERTIES']['ARTICLE']['VALUE']);
            }
            
            if (!empty($result['PREVIEW_PICTURE']))
            {
                $image = Image::resize($result['PREVIEW_PICTURE'], 1200, 600);
                $imagePath = $image['RESIZE']['SRC'] ?: $image['SRC'];
                $this->getApplication()->SetPageProperty('og:image', BaseConfiguration::isCdnEnabled() ? $imagePath : $params['SITE_URL'] . $imagePath);
            }

            CatalogViewedProductTable::refresh(
                $result['ID'], Fuser::getId(), SITE_ID, $result['ID']
            );
            
            $result['ACTION_BADGES'] = ProductActions::getInstance()->findMatchingBadgesByProductId($result['ID']);
        }

        return $result;
    }

    /**
     * @return array[][]
     */
    public function configureActions(): array
    {
        return [
            'getByXml' => [
                'prefilters' => []
            ]
        ];
    }

    /**
     * @param $xmlId
     * @return array|mixed|null
     * @throws Throwable
     * @throws \Bitrix\Main\SystemException
     */
    public static function getByXmlAction($xmlId)
    {
        if ($xmlId)
        {
            $iblockId = Configuration::getCatalogIblockId();

            $result = self::getCachedData(
                __CLASS__ . '|' . __METHOD__ . '|' . $xmlId,
                static function () use ($iblockId, $xmlId): ? array
                {
                    if (Loader::includeModule('iblock'))
                    {
                        $arFilter = ['IBLOCK_ID' => $iblockId, '=XML_ID' => $xmlId, 'ACTIVE' => 'Y'];
                        $arSelect = ['*'];
                        $result = \CIBlockElement::GetList([], $arFilter, false, false, $arSelect)->Fetch();

                        if (Tools::isNonEmptyArray($result))
                        {
                            $result = Element::normalize($result);
                            $result = Element::getProperties($iblockId, $result, false);

                            if ($result)

                            $result['PICTURE'][] = Collection::firstNotEmpty(
                                $result, 'PREVIEW_PICTURE',
                                $result, 'DETAIL_PICTURE'
                            );
                            $result['PICTURE'] = Image::resizeMulti($result['PICTURE'], 1472, 1472);
                            $result['PICTURE_SRC'] = reset($result['PICTURE'])['RESIZE']['SRC'];

                            if (isset($result['IBLOCK_SECTION_ID']))
                            {
                                $section = Section::getInstance()->getByPrimary($result['IBLOCK_SECTION_ID']);
                                $result['SECTION_CODE_PATH'] = $section['SECTION_CODE_PATH'];
                                $result['SECTION_ID'] = $result['IBLOCK_SECTION_ID'];
                                $result['SECTION_NAME'] = $section['NAME'];
                            }

                            if (isset($result['DETAIL_PAGE_URL']))
                                $result['DETAIL_PAGE_URL'] = \CComponentEngine::MakePathFromTemplate($result['DETAIL_PAGE_URL'], $result);

                            if (isset($result['CANONICAL_PAGE_URL']))
                                $result['CANONICAL_PAGE_URL'] = \CComponentEngine::MakePathFromTemplate($result['CANONICAL_PAGE_URL'], $result);
                        }
                    }

                    if ($result)
                    {
                        return [
                            'url' => $result['CANONICAL_PAGE_URL'],
                            'picture' => $result['PICTURE_SRC'],
                        ];
                    }

                    return [];
                },
                'products/getbyxml'
            );

            if (Tools::isNonEmptyArray($result))
                return $result;
            else
                throw new ObjectNotFoundException('Не найден товар');
        }
        else
            throw new ArgumentNullException('Не задан код товара');
    }
}
