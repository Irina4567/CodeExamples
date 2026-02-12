<?php

declare(strict_types = 1);

namespace Example\Api\Actions\Domain\Repository;

use Bitrix\Iblock\Elements\EO_ElementActions;
use Bitrix\Iblock\Elements\EO_ElementActions_Collection;
use Bitrix\Main\UI\PageNavigation;

/**
 * Interface ActionsRepositoryInterface
 *
 * @package \Example\Api\Actions\Domain\Repository
 */
interface ActionsRepositoryInterface
{
    /**
     * @param PageNavigation $nav
     *
     * @return EO_ElementActions_Collection
     */
    public function getList(PageNavigation $nav): EO_ElementActions_Collection;

    /**
     * @param string $code
     *
     * @return EO_ElementActions
     */
    public function getByCode(string $code): ?EO_ElementActions;
}