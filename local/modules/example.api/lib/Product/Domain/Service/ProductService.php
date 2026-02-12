<?php

declare(strict_types = 1);

namespace Example\Api\Product\Domain\Service;

use Bitrix\Main\Localization\Loc;
use Example\Api\Common\Domain\Exception\NotFoundException;
use Example\Api\Product\Application\Factory\ProductFactory;
use Example\Api\Product\Presentation\BarcodesResponse;
use Example\Api\Product\Presentation\BarcodesBoxesResponse;
use Example\Api\Product\Presentation\ProductResponse;

class ProductService
{
    /**
     * @var ProductFactory
     */
    private $factory;

    /**
     * @param \Example\Api\Product\Application\Factory\ProductFactory $factory
     */
    public function __construct(ProductFactory $factory)
    {
        $this->factory = $factory;
    }

    /**
     * @param array $ids
     * @param array $skus
     * @return \Example\Api\Product\Presentation\ProductResponse
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function batchGet(array $ids = [], array $skus = [], array $skuIds = []): ProductResponse
    {
        $productRepository = $this->factory->createProductRepository();

        $skuIdMap = empty($skus) ? [] : $productRepository->getProductIdsBySKUs($skus);

        $skuIdsMap = empty($skuIds) ? [] : $productRepository->getProductIdsBySkuIds($skuIds);

        $storesId = $this->factory->createLocationService()->getIssuingStoresId();

        $products = $productRepository->getProductEntitiesByIds(array_values(array_merge($ids, $skuIdMap, $skuIdsMap)), $storesId);


        $response = $this->factory->createProductResponse();

        foreach ($ids as $id)
        {
            if (!empty($products[$id]))
            {
                $response->addProduct($products[$id]);

                unset($products[$id]);
            }
        }

        foreach ($skus as $sku)
        {
            if (!empty($skuIdMap[$sku]) && !empty($products[$skuIdMap[$sku]]))
            {
                $response->addProduct($products[$skuIdMap[$sku]]);
            }
        }

        foreach ($skuIds as $skuId)
        {
            if (!empty($skuIdsMap[$skuId]) && !empty($products[$skuIdsMap[$skuId]]))
            {
                $response->addProduct($products[$skuIdsMap[$skuId]]);
            }
        }

        return $response;
    }

    /**
     * @param array $barcodes
     *
     * @return \Example\Api\Product\Presentation\BarcodesResponse
     * @throws \Bitrix\Main\LoaderException
     */
    final public function batchGetBarcodes(array $barcodes): BarcodesResponse
    {
        $response = $this->factory->createBarcodesResponse();

        $barcodeVOs = $this->factory->createProductRepository()->getBarcodes($barcodes);

        if (empty($barcodeVOs))
        {
            throw new NotFoundException(Loc::getMessage('Example_PRODUCT_BARCODES_NOT_FOUND'));
        }

        foreach ($barcodeVOs as $barcode)
        {
            $response->addBarcode($barcode);
        }

        return $response;
    }

    /**
     * @param array $barcodesBoxes
     *
     * @return \Example\Api\Product\Presentation\BarcodesBoxesResponse
     * @throws \Bitrix\Main\LoaderException
     */
    final public function batchGetBarcodesBoxes(array $barcodesBoxes): BarcodesBoxesResponse
    {
        $response = $this->factory->createBarcodesBoxesResponse();

        $barcodeBoxVOs = $this->factory->createProductRepository()->getBarcodesBoxes($barcodesBoxes);

        if (empty($barcodeBoxVOs))
        {
            throw new NotFoundException(Loc::getMessage('Example_PRODUCT_BARCODES_BOXES_NOT_FOUND'));
        }

        foreach ($barcodeBoxVOs as $barcode)
        {
            $response->addBarcodeBox($barcode);
        }

        return $response;
    }
}