<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\Repository;

use Bitrix\Catalog\EO_StoreProduct_Collection;

/**
 * Interface StockRepositoryInterface
 *
 * @package Example\Api\Detail\Domain\Repository
 */
interface StockRepositoryInterface
{
    /**
     * @param int   $productId
     * @param array $storeIds
     *
     * @return EO_StoreProduct_Collection
     */
    public function getStocks(int $productId, array $storeIds): EO_StoreProduct_Collection;
}