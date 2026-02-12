<?php

declare(strict_types=1);

namespace Example\Api\Actions\Presentation;

use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\Response\DataType\Page;
use Bitrix\Main\Request;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Engine;
use Throwable;
use Example\Api\Configuration;
use Example\Api\Common\Presentation\Pager;
use Example\Api\Actions\Domain\Repository\ActionsRepositoryInterface;
use Example\Api\Actions\Domain\Service\ActionsService;
use Example\Api\Common\Infrastructure\Engine\ActionFilter\Paginate;
use Example\Api\Common\Presentation\CommonController;
use Example\Api\CustomActionFilter as ApiActionFilter;

class ActionsController extends CommonController
{
    /**
     * @var ActionsRepositoryInterface
     */
    private $repository;

    public function configureActions(): array
    {
        return [
            'get' => [
                '+prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET]),
                    new ActionFilter\CloseSession(false),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'actionsList' => [
                '+prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET]),
                    new ActionFilter\CloseSession(false),
                    new Paginate(Configuration::getActionsPageElementCount()),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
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

        $this->repository = ServiceLocator::getInstance()->get('Example.shop.api.actions.repository');
        $this->repositoryBlocks = ServiceLocator::getInstance()->get('Example.shop.api.blocks.repository');
    }

    /**
     * @param string $code
     *
     * @return array
     */
    public function getAction(string $code): array
    {
        $result = (new ActionsService($this->repository, $this->repositoryBlocks))->get($code);

        if (!$result->isSuccess())
        {
            $this->addErrors($result->getErrors());
        }

        return $result->getData();
    }

    /**
     * @param PageNavigation $nav
     *
     * @return Pager|null
     */
    public function actionsListAction(PageNavigation $nav): ?Pager
    {
        $result = (new ActionsService($this->repository, $this->repositoryBlocks))->actionsList($nav);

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
     * @param Throwable $throwable
     */
    protected function runProcessingThrowable(Throwable $throwable): void
    {
        $this->handleThrowable($throwable);
    }
}
