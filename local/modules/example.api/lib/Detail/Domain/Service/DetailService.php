<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\Service;

use Bitrix\Iblock\Elements\EO_ElementGoods;
use Bitrix\Main\Error;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Result;
use Example\Api\Common\Domain\Exception\NotFoundException;
use Example\Api\Common\Domain\ValueObject\CatalogUrl;
use Example\Api\Common\Domain\ValueObject\Head;
use Example\Api\Configuration;
use Example\Api\Detail\Application\Factory\DetailFactory;
use Example\Api\Detail\Domain\Entity\Product;
use Example\Api\Detail\Presentation\AvailabilityResponse;
use Example\Api\Detail\Presentation\AmountPurchasesResponse;
use Example\Api\Detail\Presentation\DetailResponse;
use Example\Base\Component\Modules;
use Example\Catalog\Exchange\Service\PropertyInheritance;

/**
 * Class DetailService
 *
 * @package Example\Api\Detail\Domain\Service
 */
class DetailService
{
    use Modules;

    /**
     * @var DetailFactory
     */
    private $factory;

    const MAX_COUNT_PROPERTIES = 30;

    /**
     * DetailService constructor.
     *
     * @param DetailFactory $factory
     *
     * @throws \Bitrix\Main\LoaderException
     */
    public function __construct(DetailFactory $factory)
    {
        $this->requiredModules();

        $this->factory = $factory;
    }

    /**
     * @return string[]
     */
    final protected function listModules(): array
    {
        return ['iblock'];
    }


    /**
     * @param Product $product
     * @param EO_ElementGoods $element
     * @return Head
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    private function getHead(Product $product, EO_ElementGoods $element): Head
    {
        $iblockId = Configuration::getCatalogIblockId();

        $head = $this->factory->createHeadRepository()->getByElementId($product->getId(), $iblockId) ?: new Head();

        $head->setCanonical($this->getCanonicalUrl($element));

        if (empty($head->getTitle()))
        {
            $head->setTitle($product->getTitle());
        }

        if (empty($head->getPageTitle()))
        {
            $head->setPageTitle($product->getTitle());
        }

        return $head;
    }

    /**
     * @param EO_ElementGoods $element
     *
     * @return array
     */
    private function getAmountPurchasesProduct(EO_ElementGoods $element): array
    {

        $result = [
                'total' => 0,
                'text' => ''
            ];

        $buyTimes = $this->factory->createProductRepository()->getAmountPurchaseById($element->getId());

        if($buyTimes > 0)
        {
           $result['total'] = $buyTimes;
           $result['text'] = 'Купили более '.$buyTimes.' раз';;
        }

        return $result;
    }


    /**
     * @param EO_ElementGoods $element
     *
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    private function getBreadcrumbs(EO_ElementGoods $element): array
    {
        $breadcrumbs = [
            [
                'title' => Loc::getMessage('Example_API_DETAIL_HOME'),
                'url'   => '/',
            ],
        ];

        $sections = $this->factory->createSectionRepository()->getChainById($element->requireIblockSectionId());

        foreach ($sections as $section)
        {
            $breadcrumbs[] = [
                'sectionId' => (int)$section['ID'],
                'title'     => $section['NAME'],
                'url'       => $this->factory->createSectionUrlFromVariables($section),
            ];
        }

        if (!empty($section))
        {
            $breadcrumbs[] = [
                'title' => $element->getName(),
                'url' => CatalogUrl::createDetailUrlFromOrmEntity($element, $section)
            ];
        }

        return $breadcrumbs;
    }

    /**
     * @param EO_ElementGoods $element
     * @return void|CatalogUrl
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    private function getCanonicalUrl(EO_ElementGoods $element): ?CatalogUrl
    {
        $section = $this->factory->createSectionRepository()->getById($element->requireIblockSectionId());

        return CatalogUrl::createDetailUrlFromOrmEntity($element, $section)->convertToAbsolute();
    }

    /**
     * @param string $id
     *
     * @return DetailResponse
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function getDetail(string $id): DetailResponse
    {
        $element = $this->factory->createProductRepository()->getProductElementByCode($id);

        if ($element)
        {
            $iblockId = Configuration::getCatalogIblockId();

            $inheritanceProperties = PropertyInheritance::getPropertiesForSection($element->requireIblockSectionId());

            if (count($inheritanceProperties) > self::MAX_COUNT_PROPERTIES)
            {
                $inheritanceProperties = array_slice($inheritanceProperties, 0, self::MAX_COUNT_PROPERTIES);
            }

            $properties = array_filter(
                $this->factory->createPropertyRepository()->getDisplayProperties([$element->requireIblockSectionId()]),
                static function (array $property) use ($iblockId, $inheritanceProperties): bool {
                    return (empty($property['IBLOCK_ID']) || (int)$property['IBLOCK_ID'] === $iblockId) && in_array($property['CODE'], $inheritanceProperties);
                }
            );
            
            $storesId = $this->factory->createLocationService()->getIssuingStoresId();

            $product = $this->factory->createProductRepository()->getProductEntityById(
                $element->getId(),
                $storesId,
                $properties
            );

            if ($product)
            {
                $this->factory->createProductRepository()->addToViewedHistory($product->getId());

                return $this->factory->createDetailResponse($product)
                    ->setHead($this->getHead($product, $element))
                    ->setBreadcrumbs($this->getBreadcrumbs($element));
            }
        }

        throw new NotFoundException(Loc::getMessage('Example_API_DETAIL_PRODUCT_NOT_FOUND'));
    }

    /**
     * @param int $productId
     *
     * @return AvailabilityResponse
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function getAvailability(int $productId): AvailabilityResponse
    {
        $productRepository = $this->factory->createProductRepository();

        $element = $productRepository->getOfferElementById($productId);

        if ($element)
        {
            $storesId = array_diff(
                $this->factory->createLocationService()->getStoresId(),
                [Configuration::getOnlineStoreId(), Configuration::getRemoteStoreId()]
            );
            $storeRepository = $this->factory->createStoreRepository();
            $stockRepository = $this->factory->createStockRepository();

            $stocks = $stockRepository->getStocks($element->getId(), $storesId);

            $response = $this->factory->createAvailabilityResponse();

            foreach ($stocks as $stock)
            {
                $store = $storeRepository->getById($stock->requireStoreId());

                if ($store)
                {
                    $stockVO = $this->factory->createStock(
                        $this->factory->createStoreFromArray($store),
                        (int)ceil($stock->requireAmount())
                    );

                    $response->addStock($stockVO);
                }
            }

            return $response;
        }

        throw new NotFoundException(Loc::getMessage('Example_API_DETAIL_PRODUCT_NOT_FOUND'));
    }


    /**
     * @param int $productId
     * @return Result
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getAvailabilityByProduct(int $productId): Result
    {
        $result = new Result();

        $productRepository = $this->factory->createProductRepository();

        $storesId = $this->factory->createLocationService()->getStoresId();

        $offers = $productRepository->getOffersByProductIds([$productId], $storesId);

        $storeRepository = $this->factory->createStoreRepository();
        $stockRepository = $this->factory->createStockRepository();

        $data = [];

        foreach ($offers as $offer)
        {
            $stocks = $stockRepository->getStocks($offer->getId(), $storesId);

            foreach ($stocks as $stock)
            {
                if(!$data[$stock->getStoreId()]['store'])
                {
                    $store = $storeRepository->getById($stock->requireStoreId());
                    $data[$stock->getStoreId()]['store'] = $this->factory->createStoreFromArray($store);
                }

                $data[$stock->getStoreId()]['availableSizes'][] = [
                    'id' => $offer->getId(),
                    'size' => $offer->getSize()->getValue(),
                    'quantity' => (int)ceil($stock->requireAmount())
                ];
            }
        }

        if($data)
        {
            $result->setData(array_values($data));
        }
        else
        {
            $result->addError(new Error(Loc::getMessage('Example_API_DETAIL_PRODUCT_NOT_FOUND')));
        }

        return $result;
    }


    /**
     * @param string $id
     * @return string
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getElementSectionPath(string $id): string
    {
        $element = $this->factory->createProductRepository()->getProductElementByCode($id, false);

        if($element)
        {
            $sections = array_reverse($this->factory->createSectionRepository()->getChainById($element->requireIblockSectionId()));

            foreach ($sections as $section)
            {
                if($section['GLOBAL_ACTIVE'] === 'Y' && $section['ACTIVE'] === 'Y')
                {
                    return $this->factory->createSectionUrlFromVariables($section)->build();
                }
            }
        }

        return '';
    }

    /**
     * @param string $productId
     *
     * @return AmountPurchasesResponse
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function getAmountPurchases(string $productId): AmountPurchasesResponse
    {
        $element = $this->factory->createProductRepository()->getProductElementByCode($productId);

        if ($element)
        {
                return $this->factory->createAmountPurchasesResponse()
                    ->setAmountPurchaseProduct($this->getAmountPurchasesProduct($element));
        }

        throw new NotFoundException(Loc::getMessage('Example_API_DETAIL_PRODUCT_NOT_FOUND'));
    }

}