<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Application\Factory;

use Bitrix\Iblock\Elements\EO_ElementGoods;
use Bitrix\Iblock\Elements\EO_ElementOffers;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\DI\ServiceLocator;
use Example\Api\Common\Domain\Exception\ValidationException;
use Example\Api\Common\Domain\Repository\HeadRepositoryInterface;
use Example\Api\Common\Domain\Repository\PropertyRepositoryInterface;
use Example\Api\Common\Domain\Repository\SectionRepository;
use Example\Api\Store\Infrastructure\Repository\StoreRepository;
use Example\Api\Common\Domain\Service\LocationService;
use Example\Api\Common\Domain\Specification\Section\ActiveSpecification;
use Example\Api\Common\Domain\ValueObject\Coordinates;
use Example\Api\Common\Infrastructure\Repository\HeadRepository;
use Example\Api\Common\Infrastructure\Repository\PropertyRepository;
use Example\Api\Detail\Domain\Entity\Product;
use Example\Api\Detail\Domain\Entity\Store;
use Example\Api\Detail\Domain\Repository\ProductRepositoryInterface;
use Example\Api\Detail\Domain\Repository\StockRepositoryInterface;
use Example\Api\Detail\Domain\Service\DetailService;
use Example\Api\Detail\Domain\ValueObject\Phone;
use Example\Api\Detail\Domain\ValueObject\Schedule;
use Example\Api\Detail\Domain\ValueObject\Stock;
use Example\Api\Detail\Infrastructure\Repository\ProductRepository;
use Example\Api\Detail\Infrastructure\Repository\StockRepository;
use Example\Api\Detail\Presentation\AvailabilityResponse;
use Example\Api\Detail\Presentation\AmountPurchasesResponse;
use Example\Api\Detail\Presentation\DetailResponse;
use Example\Api\Filter\Domain\ValueObject\Url;
use Example\Base\Component\Modules;

/**
 * Class DetailFactory
 *
 * @package Example\Api\Detail\Application\Factory
 */
class DetailFactory
{
    use Modules;

    /**
     * DetailFactory constructor.
     *
     * @throws \Bitrix\Main\LoaderException
     */
    public function __construct()
    {
        $this->requiredModules();
    }

    /**
     * @inheritDoc
     */
    final protected function listModules(): array
    {
        return ['iblock'];
    }

    /**
     * @return DetailService
     * @throws \Bitrix\Main\LoaderException
     */
    final public function createDetailService(): DetailService
    {
        static $instance = null;

        return $instance ?? ($instance = new DetailService($this));
    }

    /**
     * @return ProductRepositoryInterface
     * @throws \Bitrix\Main\LoaderException
     */
    final public function createProductRepository(): ProductRepositoryInterface
    {
        static $instance = null;

        return $instance ?? ($instance = new ProductRepository($this));
    }

    /**
     * @return SectionRepository
     * @throws \Bitrix\Main\ObjectNotFoundException
     */
    final public function createSectionRepository(): SectionRepository
    {
        return ServiceLocator::getInstance()->get('Example.api.common.repository.section');
    }

    /**
     * @return LocationService
     * @throws \Bitrix\Main\ObjectNotFoundException
     */
    final public function createLocationService(): LocationService
    {
        return ServiceLocator::getInstance()->get('Example.api.common.service.location');
    }

    /**
     * @return PropertyRepositoryInterface
     */
    final public function createPropertyRepository(): PropertyRepositoryInterface
    {
        static $instance = null;

        return $instance ?? ($instance = new PropertyRepository());
    }

    /**
     * @return HeadRepositoryInterface
     */
    final public function createHeadRepository(): HeadRepositoryInterface
    {
        static $instance = null;

        return $instance ?? ($instance = new HeadRepository());
    }

    /**
     * @return StoreRepository
     * @throws \Bitrix\Main\ObjectNotFoundException
     */
    final public function createStoreRepository(): StoreRepository
    {
        return ServiceLocator::getInstance()->get('Example.api.store.repository.store');
    }

    /**
     * @return StockRepositoryInterface
     */
    final public function createStockRepository(): StockRepositoryInterface
    {
        static $instance = null;

        return $instance ?? ($instance = new StockRepository());
    }

    /**
     * @param EO_ElementGoods $entity
     *
     * @return Product
     * @throws ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function createProductFromOrmEntity(EO_ElementGoods $entity): Product
    {
        $product = Product::createFromOrmEntity(
            $entity,
            $this->createSectionRepository()->getById(
                $entity->requireIblockSectionId(),
                null,
                new ActiveSpecification()
            )
        );

        assert($product instanceof Product);

        return $product;
    }

    /**
     * @param Product $product
     *
     * @return DetailResponse
     */
    final public function createDetailResponse(Product $product): DetailResponse
    {
        return new DetailResponse($product);
    }

    /**
     * @param array $variables
     *
     * @return Url
     * @throws ArgumentException
     * @throws \Bitrix\Main\LoaderException
     */
    final public function createSectionUrlFromVariables(array $variables): Url
    {
        return Url::createSectionUrlFromVariables($variables);
    }

    /**
     * @return AvailabilityResponse
     */
    final public function createAvailabilityResponse(): AvailabilityResponse
    {
        return new AvailabilityResponse();
    }

    /**
     * @return AmountPurchasesResponse
     */
    final public function createAmountPurchasesResponse(): AmountPurchasesResponse
    {
        return new AmountPurchasesResponse();
    }

    /**
     * @param array $store
     *
     * @return Store
     * @throws ArgumentException
     */
    final public function createStoreFromArray(array $store): Store
    {
        if (!empty($store['ID'] && !empty($store['NAME'])))
        {
            try
            {
                $entity = new Store((int)$store['ID'], (string)$store['NAME']);

                if (!empty($store['ADDRESS']))
                {
                    $entity->setAddress((string)$store['ADDRESS']);
                }

                if (!empty($store['UF_METRO']))
                {
                    $entity->setMetro((string)$store['UF_METRO']);
                }

                if (!empty($store['GPS_N']) && !empty($store['GPS_S']))
                {
                    $entity->setCoordinates(new Coordinates((float)$store['GPS_N'], (float)$store['GPS_S']));
                }

                if (!empty($store['PHONE']))
                {
                    $entity->setPhone(new Phone((string)$store['PHONE']));
                }

                if (!empty($store['SCHEDULE']))
                {
                    $entity->setSchedule(new Schedule((string)$store['SCHEDULE']));
                }

                if (!empty($store['ISSUING_CENTER']))
                {
                    $entity->setIssuingCenter($store['ISSUING_CENTER'] === 'Y');
                }

                if (!empty($store['XML_ID']))
                {
                    $entity->setGuid((string)$store['XML_ID']);
                }

                return $entity;
            }
            catch (ValidationException $e)
            {
                throw new ArgumentException('Invalid store data: ' . $e->getMessage(), 'store', $e);
            }
        }

        throw new ArgumentException('Invalid store data', 'store');
    }

    /**
     * @param Store $store
     * @param int   $quantity
     *
     * @return Stock
     */
    final public function createStock(Store $store, int $quantity): Stock
    {
        return new Stock($store, $quantity);
    }
}