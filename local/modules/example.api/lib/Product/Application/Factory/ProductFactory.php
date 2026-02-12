<?php

declare(strict_types = 1);

namespace Example\Api\Product\Application\Factory;

use Bitrix\Iblock\Elements\EO_ElementGoods;
use Bitrix\Iblock\Elements\EO_ElementOffers;
use Bitrix\Main\ArgumentException;
use Bitrix\Main\DI\ServiceLocator;
use Example\Api\Common\Domain\Entity\ProductSize;
use Example\Api\Common\Domain\Repository\SectionRepository;
use Example\Api\Common\Domain\Service\LocationService;
use Example\Api\Common\Domain\Specification\Section\ActiveSpecification;
use Example\Api\Product\Domain\Entity\Product;
use Example\Api\Product\Domain\Repository\ProductRepositoryInterface;
use Example\Api\Product\Domain\Service\ProductService;
use Example\Api\Product\Domain\ValueObject\Barcode;
use Example\Api\Product\Domain\ValueObject\BarcodeBox;
use Example\Api\Product\Infrastructure\Repository\ProductRepository;
use Example\Api\Product\Presentation\BarcodesResponse;
use Example\Api\Product\Presentation\BarcodesBoxesResponse;
use Example\Api\Product\Presentation\ProductResponse;

class ProductFactory
{
    /**
     * @return \Example\Api\Product\Domain\Service\ProductService
     */
    final public function createProductService(): ProductService
    {
        static $instance = null;

        return $instance ?? ($instance = new ProductService($this));
    }

    /**
     * @return \Example\Api\Product\Domain\Repository\ProductRepositoryInterface
     * @throws \Bitrix\Main\LoaderException
     */
    final public function createProductRepository(): ProductRepositoryInterface
    {
        static $instance = null;

        return $instance ?? ($instance = new ProductRepository($this));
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
     * @return SectionRepository
     * @throws \Bitrix\Main\ObjectNotFoundException
     */
    final public function createSectionRepository(): SectionRepository
    {
        return ServiceLocator::getInstance()->get('Example.api.common.repository.section');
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
     * @return ProductResponse
     */
    final public function createProductResponse(): ProductResponse
    {
        return new ProductResponse();
    }

    /**
     * @param string $code
     * @param int    $productId
     * @param int    $offerId
     *
     * @return \Example\Api\Product\Domain\ValueObject\Barcode
     */
    final public function createBarcode(string $code, int $productId, int $offerId): Barcode
    {
        return new Barcode($code, $productId, $offerId);
    }

    /**
     * @return BarcodesResponse
     */
    final public function createBarcodesResponse(): BarcodesResponse
    {
        return new BarcodesResponse();
    }


    /**
     * @param string $code
     * @param string    $productId
     *
     * @return \Example\Api\Product\Domain\ValueObject\Barcode
     */
    final public function createBarcodeBox(string $code, int $productId): BarcodeBox
    {
        return new BarcodeBox($code, $productId);
    }

    /**
     * @return BarcodesResponse
     */
    final public function createBarcodesBoxesResponse(): BarcodesBoxesResponse
    {
        return new BarcodesBoxesResponse();
    }
}