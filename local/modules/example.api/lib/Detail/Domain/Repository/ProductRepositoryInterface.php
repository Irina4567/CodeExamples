<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\Repository;

use Bitrix\Iblock\Elements\EO_ElementGoods;
use Bitrix\Iblock\Elements\EO_ElementOffers;
use Example\Api\Common\Domain\Repository\ProductRepositoryInterface as CommonProductRepositoryInterface;
use Example\Api\Detail\Domain\Entity\Product;

/**
 * Interface ProductRepositoryInterface
 *
 * @package Example\Api\Detail\Domain\Repository
 */
interface ProductRepositoryInterface extends CommonProductRepositoryInterface
{
    /**
     * @param int $id
     *
     * @return EO_ElementOffers|null
     */
    public function getOfferElementById(int $id): ?EO_ElementOffers;

    /**
     * @param int   $id
     * @param array $storesId
     * @param array $properties
     *
     * @return Product|null
     */
    public function getProductEntityById(int $id, array $storesId, array $properties): ?Product;

    /**
     * @param int $productId
     *
     * @return void
     */
    public function addToViewedHistory(int $productId): void;

    /**
     * @param int $productId
     * @param
     *
     * @return int
     */
    public function getAmountPurchaseById(int $productId): int;
}