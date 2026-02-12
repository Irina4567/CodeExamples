<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Catalog\StoreProductTable;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\Error;
use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\UrlManager;
use Bitrix\Sale\Delivery\Services\Table;
use Example\Base\Component\Tools;
use Example\OmsClient\Configuration;
use Example\Base\Component\Base;
use Example\Base\Text\StringHelper;
use Example\OmsClient\Oms\Delivery;
use Example\Shop\Location;
use Example\Base\Helpers\Image;
use Example\Shop\Configuration as ShopConfiguration;

class DeliveryInfoComponent extends Base
{
    public function onPrepareComponentParams($params)
    {
        parent::onPrepareComponentParams($params);
        
        $params['CURRENT_CITY'] = Location::getLocation();
        $params['FULL_LOCATION_INFO'] = Location::getFullInfoLocation($params['CURRENT_CITY']);
        $params['POST_FORM_ACTION_URI'] = UrlManager::getInstance()->createByBitrixComponent($this, 'send');

        return $params;
    }

    protected function listModules(): array
    {
        return ['sale', 'catalog', 'example.omsclient'];
    }

    /**
     * @return array
     */
    public function configureActions(): array
    {
        return [
            'send' => [
                'prefilters' => [
                    new ActionFilter\Csrf(),
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST])
                ]
            ]
        ];
    }

    public function sendAction()
    {
        $postParams = $this->request->getPostList()->toArray();

        $result = [];

        foreach ($postParams as $key => $item)
        {
            $postParams[$key] = htmlspecialchars(trim($item));
        }

        if ($postParams['city'] && $postParams['kladr'])
        {
            $result = $this->getDeliveryList($postParams['city'], $postParams['zip'], $postParams['fias'], $postParams['kladr']);
        }

        if (!Tools::isNonEmptyArray($result))
        {
            $this->addError(new Error('Доставка не доступна в этот город', 'delivery_not_exist'));
        }

        return ['items' => array_values($result)];
    }

    /**
     * @param $city
     * @param $zip
     * @param $fias
     * @param $kladr
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\Config\ConfigurationException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    private function getDeliveryList($city, $zip, $fias, $kladr)
    {
        $result = [];
        $imageList = [];

        $iterator = Table::query()
            ->setSelect(['ID', 'NAME', 'CODE', 'LOGOTIP'])
            ->where('ACTIVE', 'Y')
            ->setOrder([
                'SORT' => 'ASC',
            ])
            ->setCacheTtl(3600)
            ->exec();

        foreach ($iterator as $item)
        {
            $result[$item['CODE']] = ['name' => $item['NAME'], 'image' => $item['LOGOTIP']];
            $imageList[$item['LOGOTIP']] = $item['LOGOTIP'];
        }

        if (Tools::isNonEmptyArray($imageList))
        {
            $imageList = Image::resizeMulti($imageList, 160, 160);
        }

        $basket = [];

        if (!ShopConfiguration::isLamodaActive())
        {
            $offer = StoreProductTable::query()
                ->addSelect('PRODUCT_ID')
                ->where('AMOUNT', '>', 0)
                ->where('STORE_ID', ShopConfiguration::getOnlineStoreId())
                ->setLimit(1)
                ->addOrder('AMOUNT', 'desc')
                ->fetch();

            if ($offer['PRODUCT_ID']) {
                $offer['XML_ID'] = ElementTable::query()
                    ->addSelect('XML_ID')
                    ->where('ID', $offer['PRODUCT_ID'])
                    ->fetch()['XML_ID'];
            }

            $basket = [
                'basket' => [
                    [
                        'sku' => $offer['XML_ID'],
                        'quantity' => '1',
                    ]
                ],
            ];
        }

        $data = array_merge([
            'services' => array_keys($result),
            'zip' => $zip,
            'city' => $city,
            'fiasId' => $fias,
            'cityFias' => $fias,
            'cityKladr' => $kladr,
            'brand'=>'example',
        ], $basket);

        $deliveyOms = new Delivery();
        $queryResult = $deliveyOms->calculate($data);
        
        foreach ($result as $key => $item)
        {
            if ($queryResult[$key]['errors'] || empty($queryResult[$key]))
            {
                unset($result[$key]);
            }
            else
            {
                $result[$key]['price'] = $queryResult[$key]['price'] > 0 ? $queryResult[$key]['price'] . ' руб.' : 'Бесплатно';
                $result[$key]['image_srcset'] = $imageList[$result[$key]['image']]['SRCSET'];
                $result[$key]['image'] = $imageList[$result[$key]['image']]['RESIZE']['SRC'];
                if ($queryResult[$key]['periodFrom'] && $queryResult[$key]['periodTo'])
                {
                    $periodToInitial = $queryResult[$key]['periodTo'];
                    $queryResult[$key]['periodTo'] = $queryResult[$key]['periodTo'] . ' ' . StringHelper::getNumericCase($queryResult[$key]['periodTo'], 'день', 'день', 'дня', 'дней');
                    $result[$key]['days'] = $queryResult[$key]['periodFrom'] == $periodToInitial ? $queryResult[$key]['periodTo'] : $queryResult[$key]['periodFrom'] . '-' . $queryResult[$key]['periodTo'];
                }
                else
                {
                    if ($key == 'example:pickup')
                    {
                        $result[$key]['days'] = '2 рабочих часа';
                        $result[$key]['more_info'] = 'Дождитесь SMS о готовности заказа';
                    }
                    else
                    {
                        $result[$key]['days'] = 'нет данных';
                    }
                }

                 if ($key == 'example:cdek.pickup')
                 {
                     $result[$key]['more_desc'] = [
                         'Срок хранения заказа в пункте выдачи СДЭК – 7 дней.',
                         'Срок хранения заказа в постамате СДЭК – 3 дня.',
                         'Получить посылку может человек, указанный в заказе, предъявив свой документ, удостоверяющий личность.'
                     ];
                 }
                 elseif ($key == 'example:cdek.courier')
                 {
                     $result[$key]['more_desc'] = [
                         'Примерка товара при курьере возможна в течение 15 минут с момента его приезда.',
                         'Возможен частичный выкуп заказа.'
                     ];
                 }
                 elseif ($key == 'example:fivepost.pickup')
                 {
                     $result[$key]['more_desc'] = [
                         'Срок хранения заказа в пункте выдачи 5Post – 7 дней.',
                         'Нет возможности примерки',
                         'Только полный выкуп'
                     ];
                 }

                $fitting = $queryResult[$key]['fitting'] || $queryResult[$key]['data']['fitting'];
                if ($fitting)
                {
                    $result[$key]['fitting'] = 'Примерка / Частичная покупка';
                }

                if ($queryResult[$key]['reserve'] > 0)
                {
                    $result[$key]['reserve_text'] = StringHelper::getNumericCase($queryResult[$key]['reserve'], 'день', 'день', 'дня', 'дней').' хранения';
                    $result[$key]['reserve_days'] = $queryResult[$key]['reserve'];
                }

                $payTypeArr = $queryResult[$key]['payType'] ?? $queryResult[$key]['data']['payType'] ?? [];

                if (Tools::isNonEmptyArray($payTypeArr))
                {
                    foreach ($payTypeArr as $payType)
                    {
                        $result[$key]['pay_'.$payType] = true;
                    }
                }
            }
        }

        return $result;
    }

    /**
     * @param array $params
     * @param array $result
     * @return array|mixed
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     */
    protected function processComponentResult(array $params = [], array $result = []): array
    {
        return $result;
    }
}
