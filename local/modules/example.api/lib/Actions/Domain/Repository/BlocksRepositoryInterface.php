<?php

declare(strict_types = 1);

namespace Example\Api\Actions\Domain\Repository;

use Bitrix\Iblock\Elements\EO_ElementBlocks;
use Bitrix\Iblock\Elements\EO_ElementBlocks_Collection;

/**
 * Interface BlocksRepositoryInterface
 *
 * @package \Example\Api\Actions\Domain\Repository
 */
interface BlocksRepositoryInterface
{
    /**
     * @param int $id
     *
     * @return EO_ElementBlocks
     */
    public function getById(int $id): ?EO_ElementBlocks;
}