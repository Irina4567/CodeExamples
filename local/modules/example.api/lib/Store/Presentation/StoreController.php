<?php

declare(strict_types=1);

namespace Example\Api\Store\Presentation;

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Response\DataType\Page;
use Bitrix\Main\Request;
use Bitrix\Main\UI\PageNavigation;
use Example\Api\Common\Infrastructure\Engine\ActionFilter\Paginate;
use Example\Api\Common\Presentation\Pager;
use Example\Api\Configuration;
use Example\Api\Store\Domain\Service\StoreService;
use Example\Api\Common\Presentation\CommonController;
use Example\Api\CustomActionFilter as ApiActionFilter;

class StoreController extends CommonController
{
    public function configureActions(): array
    {
        return [
            'list' => [
                '+prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET]),
                    new ActionFilter\CloseSession(false),
                    new Paginate(Configuration::getShopsPageElementCount()),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'get' => [
                '+prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET]),
                    new ActionFilter\CloseSession(false),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'cities' => [
                '+prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET]),
                    new ActionFilter\CloseSession(false),
                    new Paginate(Configuration::getShopsPageElementCount()),
                    new ApiActionFilter\CustomToken(),
                ],
            ]
        ];
    }

    /**
     * @param Request|null $request
     *
     * @throws \Bitrix\Main\ObjectNotFoundException
     */
    public function __construct(Request $request = null)
    {
        parent::__construct($request);
    }

    /**
     * @param PageNavigation $nav
     * @param string $city
     *
     * @return array
     */
    public function listAction(PageNavigation $nav, string $city = ''): ?Pager
    {
        $result = (new StoreService())->list($city, $nav);

        if (!$result->isSuccess())
        {
            $this->addErrors($result->getErrors());
        }

        return $result->isSuccess() ? new Pager(
            $nav,
            new Page(
                'items',
                $result->getData(),
                $nav->getRecordCount()
            )
        ) : null;
    }

    /**
     * @param string $id
     *
     * @return array
     */
    public function getAction(string $id = ''): array
    {
        $result = (new StoreService())->getById((int) $id);

        if (!$result->isSuccess())
        {
            $this->addErrors($result->getErrors());
        }

        return $result->getData();
    }

    /**
     * @param PageNavigation $nav
     * @return array
     */
    public function citiesAction(PageNavigation $nav): ?Pager
    {
        $result = (new StoreService())->citiesList($nav);

        if (!$result->isSuccess())
        {
            $this->addErrors($result->getErrors());
        }

        return $result->isSuccess() ? new Pager(
            $nav,
            new Page(
                'items',
                $result->getData(),
                $nav->getRecordCount()
            )
        ) : null;
    }
}
