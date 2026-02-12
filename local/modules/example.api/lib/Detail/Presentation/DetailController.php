<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Presentation;

use Bitrix\Main\Context;
use Bitrix\Main\Engine\ActionFilter\CloseSession;
use Bitrix\Main\Engine\ActionFilter\ContentType;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Main\Engine\ActionFilter\HttpMethod;
use Bitrix\Main\Error;
use Throwable;
use Example\Api\Common\Domain\Exception\NotFoundException;
use Example\Api\Common\Presentation\CommonController;
use Example\Api\Detail\Application\Factory\DetailFactory;
use Example\Api\CustomActionFilter as ApiActionFilter;
use Example\Api\Search\Application\Factory\SearchFactory;
use Example\Api\Search\Presentation\SearchResponse;

/**
 * Class DetailController
 *
 * @package Example\Api\Detail\Presentation
 */
class DetailController extends CommonController
{
    /**
     * @inheritDoc
     */
    final public function configureActions(): array
    {
        return [
            'get' => [
                '+prefilters' => [
                    new HttpMethod([HttpMethod::METHOD_GET]),
                    new CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'getByExternalCode' => [
                '+prefilters' => [
                    new HttpMethod([HttpMethod::METHOD_POST]),
                    new ContentType([ContentType::JSON]),
                    new CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'getAvailability' => [
                '+prefilters' => [
                    new HttpMethod([HttpMethod::METHOD_GET]),
                    new CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'getAvailabilityByProduct' => [
                '+prefilters' => [
                    new HttpMethod([HttpMethod::METHOD_GET]),
                    new CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
            'getAmountPurchases' => [
                '+prefilters' => [
                    new HttpMethod([HttpMethod::METHOD_GET]),
                    new CloseSession(),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
        ];
    }

    /**
     * @param string $id
     *
     * @return DetailResponse
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function getAction(string $id): ?DetailResponse
    {
        $service = (new DetailFactory())->createDetailService();
        try
        {
            return $service->getDetail($id);
        }
        catch (NotFoundException $exception)
        {
            if($elementSectionPath = $service->getElementSectionPath($id))
            {
                $response = Context::getCurrent()->getResponse();
                $response->setStatus(self::STATUS_SEE_OTHER);
                $this->addError(new Error($exception->getMessage(), 'see_other', ['location' => $elementSectionPath]));

                return null;
            }

            throw $exception;
        }
    }

    /**
     * @param array $externalCodeList
     *
     * @return DetailResponse
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function getByExternalCodeAction(PageNavigation $nav, array $externalCodeList = []): SearchResponse
    {
        return (new SearchFactory())->createSearchService()->searchByExternalCodeList($nav, $externalCodeList);
    }

    /**
     * @param int $id
     *
     * @return AvailabilityResponse
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function getAvailabilityAction(int $id): AvailabilityResponse
    {
        return (new DetailFactory())->createDetailService()->getAvailability($id);
    }


    /**
     * @param int $id
     * @return array
     * @throws \Bitrix\Main\LoaderException
     */
    final public function getAvailabilityByProductAction(int $id): array
    {
        $result = (new DetailFactory())->createDetailService()->getAvailabilityByProduct($id);

        if (!$result->isSuccess())
        {
            $this->addErrors($result->getErrors());
        }

        return $result->getData();
    }

    /**
     * @param string $id
     *
     * @return AmountPurchasesResponse
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    final public function getAmountPurchasesAction(string $id): AmountPurchasesResponse
    {
        return (new DetailFactory())->createDetailService()->getAmountPurchases($id);
    }

    /**
     * @param Throwable $throwable
     */
    protected function runProcessingThrowable(Throwable $throwable): void
    {
        $this->handleThrowable($throwable);
    }
}