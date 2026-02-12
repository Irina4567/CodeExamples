<?php

declare(strict_types=1);

namespace Example\Api\Actions\Infrastructure\Repository;

use Bitrix\Iblock\Elements\ElementBlocksTable;
use Bitrix\Iblock\Elements\EO_ElementBlocks;
use Bitrix\Iblock\Elements\EO_ElementBlocks_Collection;
use Bitrix\Iblock\ORM\Query;
use \Example\Api\Actions\Domain\Repository\BlocksRepositoryInterface;

class BlocksRepository implements BlocksRepositoryInterface
{
    /**
     * @param int $id
     *
     * @return EO_ElementBlocks
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getById(int $id): ?EO_ElementBlocks
    {
        $query = $this->getBaseQuery()
            ->addSelect('PRODUCTS')
            ->addSelect('BUTTON_TEXT', 'BUTTON_TEXT')
            ->addSelect('BUTTON_LINK', 'BUTTON_LINK')
            ->where('ID', $id);

        return $query->fetchObject();
    }

    /**
     * @return Query
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\SystemException
     */
    private function getBaseQuery(): Query
    {
        return ElementBlocksTable::query()
            ->addSelect('ID')
            ->addSelect('CODE')
            ->addSelect('NAME')
            ->where('ACTIVE', true)
            ->setCacheTtl(30)
        ;
    }
}
