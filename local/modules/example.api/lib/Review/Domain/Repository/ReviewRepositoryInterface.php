<?php

declare(strict_types=1);

namespace Example\Api\Review\Domain\Repository;

use Bitrix\Main\UI\PageNavigation;

/**
 * Interface ReviewRepositoryInterface
 *
 * @package Example\Api\Review\Domain\Repository
 */
interface ReviewRepositoryInterface
{
    /**
     * @param int $productId
     * @return array
     */
    public function getSummary(int $productId): array;

    /**
     * @param int $productId
     * @param array $data
     * @return bool
     */
    public function addReview(int $productId, array $data): bool;

    /**
     * @param array $filter
     * @param array $selectedFields
     * @return array
     */
    public function getElementByFilter(array $filter = [], array $selectedFields = []): array;

    /**
     * @param PageNavigation $nav
     * @param array $filter
     * @return array
     */
    public function getList(PageNavigation $nav, array $filter = []): array;

    /**
     * @return array
     */
    public function getFields(): array;

    /**
     * @return array
     */
    public function getProps(): array;
}
