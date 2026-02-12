<?php

declare(strict_types = 1);

namespace Example\Api\Store\Domain\Repository;

use Bitrix\Catalog\EO_Store_Collection;
use Bitrix\Main\UI\PageNavigation;

/**
 * Interface StoreRepositoryInterface
 *
 * @package Example\Api\Store\Domain\Repository
 */
interface StoreRepositoryInterface
{
    public function getById(int $id): ?array;

    public function getByGuid(string $guid): ?array;

    public function getAll(?PageNavigation $nav = null, bool $isActiveStores = true): array;
}
