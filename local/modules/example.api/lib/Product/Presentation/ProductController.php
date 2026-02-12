<?php

declare(strict_types = 1);

namespace Example\Api\Product\Presentation;

use Bitrix\Main\Engine\ActionFilter\CloseSession;
use Bitrix\Main\Engine\ActionFilter\ContentType;
use Bitrix\Main\Engine\ActionFilter\HttpMethod;
use Throwable;
use Example\Api\Common\Presentation\CommonController;
use Example\Api\Product\Application\Factory\ProductFactory;
use Example\Api\CustomActionFilter as ApiActionFilter;

class ProductController extends CommonController
{
    /**
     * @inheritDoc
     */
    final public function configureActions(): array
    {
        return [
            'batchGet' => [
                '+prefilters' => [
                    new ContentType([ContentType::JSON]),
                    new HttpMethod([HttpMethod::METHOD_POST]),
                    new CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'batchGetBarcodes' => [
                '+prefilters' => [
                    new HttpMethod([HttpMethod::METHOD_GET]),
                    new CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'batchGetBarcodesBoxes' => [
                '+prefilters' => [
                    new HttpMethod([HttpMethod::METHOD_GET]),
                    new CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'batchGetBarcodesUniversal' => [
                '+prefilters' => [
                    new HttpMethod([HttpMethod::METHOD_GET]),
                    new CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
        ];
    }

    /**
     * @param array $id
     * @param array $sku
     * @param array $skuIds
     * @return \Example\Api\Product\Presentation\ProductResponse
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function batchGetAction(array $id = [], array $sku = [], array $skuIds = []): ProductResponse
    {
        return (new ProductFactory())->createProductService()->batchGet($id, $sku, $skuIds);
    }

    /**
     * @param array $barcodes
     * @return BarcodesResponse
     * @throws \Bitrix\Main\LoaderException
     */
    final public function batchGetBarcodesAction(array $barcodes): BarcodesResponse
    {
        return (new ProductFactory())->createProductService()->batchGetBarcodes($barcodes);
    }

    /**
     * @param array $barcodes
     * @return BarcodesBoxesResponse
     * @throws \Bitrix\Main\LoaderException
     */
    final public function batchGetBarcodesBoxesAction(array $barcodes): BarcodesBoxesResponse
    {
        return (new ProductFactory())->createProductService()->batchGetBarcodesBoxes($barcodes);
    }

    /**
     * @param array $barcodes
     * @return BarcodesBoxesResponse|BarcodesResponse
     * @throws \Bitrix\Main\LoaderException
     */
    final public function batchGetBarcodesUniversalAction(array $barcodes)
    {
        try
        {
            $barBoxes =  (new ProductFactory())->createProductService()->batchGetBarcodesBoxes($barcodes);
            if ($barBoxes->barCodesCount() > 0) {
                return $barBoxes;
            }
        }
        catch (\Exception $e){}

        return (new ProductFactory())->createProductService()->batchGetBarcodes($barcodes);
    }

    /**
     * @param Throwable $throwable
     */
    final protected function runProcessingThrowable(Throwable $throwable): void
    {
        $this->handleThrowable($throwable);
    }
}
