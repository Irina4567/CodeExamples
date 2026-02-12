<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Infrastructure\Repository;

use Bitrix\Catalog\EO_StoreProduct_Collection;
use Bitrix\Catalog\StoreProductTable;
use Example\Api\Detail\Domain\Repository\StockRepositoryInterface;
use Example\Base\Component\Modules;

/**
 * Class StockRepository
 *
 * @package Example\Api\Detail\Infrastructure\Repository
 */
class StockRepository implements StockRepositoryInterface
{
    use Modules;

    /**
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
        return ['catalog'];
    }

    /**
     * @param int   $productId
     * @param array $storeIds
     *
     * @return EO_StoreProduct_Collection
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function getStocks(int $productId, array $storeIds): EO_StoreProduct_Collection
    {
        return $storeIds
            ? StoreProductTable
                ::query()
                ->setSelect(['ID', 'STORE_ID', 'PRODUCT_ID', 'AMOUNT'])
                ->where('PRODUCT_ID', '=', $productId)
                ->whereIn('STORE_ID', $storeIds)
                ->where('AMOUNT', '>', 0)
                ->fetchCollection()
            : StoreProductTable::createCollection();
    }
}