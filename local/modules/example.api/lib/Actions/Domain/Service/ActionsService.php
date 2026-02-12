<?php

declare(strict_types=1);

namespace Example\Api\Actions\Domain\Service;

use Bitrix\Iblock\Elements\EO_ElementActions;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Result;
use Bitrix\Main\UI\PageNavigation;
use Example\Api\Common\Domain\Exception\NotFoundException;
use Example\Api\Actions\Domain\Repository\ActionsRepositoryInterface;
use Example\Api\Actions\Domain\Repository\BlocksRepositoryInterface;
use Example\Api\Actions\Domain\ValueObject\ActionsListItem;
use Example\Api\Actions\Domain\ValueObject\ActionsItem;

class ActionsService
{
    /**
     * @var ActionsRepositoryInterface
     */
    private $actionsRepository;

    /**
     * @var BlocksRepositoryInterface
     */
    private $blocksRepository;

    /**
     * PromoService constructor.
     */
    public function __construct(ActionsRepositoryInterface $repository, BlocksRepositoryInterface $repositoryBlocks)
    {
        $this->actionsRepository = $repository;
        $this->blocksRepository = $repositoryBlocks;
    }

    /**
     * @param string $code
     *
     * @return Result
     */
    public function get(string $code): Result
    {
        $result = new Result();

        $item = $this->actionsRepository->getByCode($code);

        if ($item)
        {
            $data = ActionsItem::createFromORMEntity($item)->jsonSerialize();

            $result->setData($data);
        }
        else
        {
            throw new NotFoundException(Loc::getMessage('Example_SHOP_API_ACTION_NOT_FOUND'));
        }

        return $result;
    }

    /**
     * @param PageNavigation $nav
     *
     * @return Result
     */
    public function actionsList(PageNavigation $nav): Result
    {
        $result = new Result();

        $collection = $this->actionsRepository->getList($nav);

        $items = [];

        foreach ($collection as $item)
        {
            $items[] = ActionsListItem::createFromORMEntity($item)->jsonSerialize();
        }

        $result->setData($items);

        return $result;
    }
}
