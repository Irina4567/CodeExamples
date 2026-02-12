<?php

declare(strict_types = 1);

namespace Example\Api\Product\Domain\Repository;

interface ProductRepositoryInterface
{
    /**
     * @param array $skus
     * @return array
     */
    public function getProductIdsBySKUs(array $skus): array;

    /**
     * @param array $skus
     * @return array
     */
    public function getProductIdsBySkuIds(array $skuIds): array;

    /**
     * @param array $articles
     * @return array
     */
    public function getProductIdsByArticles(array $articles): array;

    /**
     * @param array $productIds
     * @param array $storesId
     *
     * @return array
     */
    public function getProductEntitiesByIds(array $productIds, array $storesId = [], $active = true): array;

    /**
     * @param array $barcodes
     *
     * @return array
     */
    public function getBarcodes(array $barcodes): array;
}