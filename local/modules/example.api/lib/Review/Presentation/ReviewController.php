<?php

declare(strict_types=1);

namespace Example\Api\Review\Presentation;

use Bitrix\Main\Engine;
use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Engine\JsonPayload;
use Bitrix\Main\Engine\Response\DataType\Page;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Sale\Internals\Input\File;
use Example\Api\Common\Infrastructure\Engine\ActionFilter\Paginate;
use Example\Api\Common\Presentation\Pager;
use Example\Api\Configuration;
use Example\Api\Review\Domain\Service\ReviewService;
use Example\Api\Common\Presentation\CommonController;
use Example\Base\Globals;
use Example\Api\Review\Application\DTO\FilterDTO;
use Example\Api\CustomActionFilter as ApiActionFilter;

class ReviewController extends CommonController
{
    use Globals;

    /**
     * @inheritDoc
     */
    public function configureActions(): array
    {
        return [
            'list' => [
                '+prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET]),
                    new Paginate(Configuration::getReviewPageElementCount()),
                    new ActionFilter\CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'userListByUserMindboxId' => [
                '+prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_GET]),
                    new ActionFilter\CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'add' => [
                '+prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST]),
                    new ActionFilter\CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
        ];
    }

    /**
     * @param int $productId
     * @param PageNavigation $nav
     * @return Pager|null
     */
    public function listAction(int $productId, PageNavigation $nav): ?Pager
    {
        $filter = FilterDTO::createFromArray($this->getRequest()->toArray());

        $result = (new ReviewService())->getProductReviews($productId, $nav, $filter);

        if (!$result->isSuccess())
        {
            $this->addErrors($result->getErrors());
        }

        return $result->isSuccess() ? new Pager(
            $nav,
            new Page(
                'reviews',
                $result->getData(),
                $nav->getRecordCount()
            )
        ) : null;
    }

    /**
     * @param int $productId
     * @param JsonPayload $payload
     * @return array
     */
    public function addAction(int $productId, JsonPayload $payload): array
    {
        $payloadData = (array) $payload->getData();
        $payloadData['productId'] = $productId;

        $result = (new ReviewService())->addReview($productId, $payloadData);

        if (!$result->isSuccess())
        {
            $this->addErrors($result->getErrors());
        }

        return $result->getData();
    }

    /**
     * @param PageNavigation $nav
     * @param int $mindboxUserId
     * @return Pager|null
     */
    public function userListByUserMindboxIdAction(PageNavigation $nav, int $mindboxUserId): ?Pager
    {
        $filter = FilterDTO::createFromArray($this->getRequest()->toArray());

        $result = (new ReviewService())->getUserReviewListByUserMindboxId($nav, $mindboxUserId, $filter);

        if (!$result->isSuccess())
        {
            $this->addErrors($result->getErrors());
        }

        return $result->isSuccess() ? new Pager(
            $nav,
            new Page(
                'reviews',
                $result->getData(),
                $nav->getRecordCount()
            )
        ) : null;
    }
}
