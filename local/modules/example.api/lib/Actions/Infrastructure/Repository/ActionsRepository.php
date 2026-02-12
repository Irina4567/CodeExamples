<?php

declare(strict_types=1);

namespace Example\Api\Actions\Infrastructure\Repository;

use Bitrix\Iblock\Elements\ElementActionsTable;
use Bitrix\Iblock\Elements\EO_ElementActions;
use Bitrix\Iblock\Elements\EO_ElementActions_Collection;
use Bitrix\Iblock\ORM\Query;
use Bitrix\Main\ORM\Query\Filter\ConditionTree;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\UI\PageNavigation;
use Example\Api\Actions\Domain\Repository\ActionsRepositoryInterface;

class ActionsRepository implements ActionsRepositoryInterface
{
    /**
     * @param PageNavigation $nav
     *
     * @return EO_ElementActions_Collection
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getList(PageNavigation $nav): EO_ElementActions_Collection
    {
        $now = new DateTime();

        $query = $this->getBaseQuery()
            ->addSelect('PREVIEW_TEXT')
            ->addSelect('PREVIEW_PICTURE')
            ->addSelect('PREVIEW_TEXT')
            ->addSelect('PREVIEW_PICTURE')
            ->addSelect('IBLOCK.DETAIL_PAGE_URL')
            ->addSelect('IBLOCK_SECTION')
            ->where('ACTIVE', true)
            ->where(Query::filter()
                    ->logic('OR')
                    ->where('ACTIVE_TO', '>=', $now)
                    ->whereNull('ACTIVE_TO')
            )
            ->where(Query::filter()
                ->logic('OR')
                ->where('ACTIVE_FROM', '<=', $now)
                ->whereNull('ACTIVE_FROM')
            )
            ->setOrder(['SORT' => 'ASC', 'ID' => 'DESC'])
            ->setLimit($nav->getLimit())
            ->setOffset($nav->getOffset())
            ->countTotal(true);

        $result = $query->exec();
        $nav->setRecordCount($result->getCount());

        return $result->fetchCollection();
    }

    /**
     * @param string $code
     *
     * @return EO_ElementActions
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getByCode(string $code): ?EO_ElementActions
    {
        $query = $this->getBaseQuery()
            ->addSelect('DETAIL_TEXT')
            ->addSelect('DETAIL_PICTURE')
            ->addSelect('PREVIEW_TEXT')
            ->addSelect('PREVIEW_PICTURE')
            ->addSelect('FILE')
            ->where(Query::filter()
                ->logic(ConditionTree::LOGIC_OR)
                ->where('ID', '=', $code)
                ->where('CODE', '=', $code)
            );

        return $query->fetchObject();
    }

    /**
     * @return Query
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\SystemException
     */
    private function getBaseQuery(): Query
    {
        return ElementActionsTable::query()
            ->addSelect('ID')
            ->addSelect('CODE')
            ->addSelect('NAME')
            ->addSelect('ACTIVE_TO')
            ->addSelect('ACTIVE_FROM')
            ->where('WF_STATUS_ID', 1)
            ->whereNull('WF_PARENT_ELEMENT_ID')
            ->setCacheTtl(30)
        ;
    }
}
