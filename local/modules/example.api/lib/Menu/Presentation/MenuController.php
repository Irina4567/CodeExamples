<?php

declare(strict_types = 1);

namespace Example\Api\Menu\Presentation;

use Bitrix\Main\Engine\ActionFilter\HttpMethod;
use Example\Api\Menu\Application\Factory\MenuFactory;
use Example\Api\Common\Presentation\CommonController;
use Example\Api\CustomActionFilter as ApiActionFilter;

/**
 * Class MenuController
 *
 * @package Example\Api\Menu\Presentation
 */
class MenuController extends CommonController
{
    /**
     * @inheritDoc
     */
    public function configureActions(): array
    {
        return [
            'get' => [
                '+prefilters' => [
                    new HttpMethod([HttpMethod::METHOD_GET]),
                    new ApiActionFilter\CustomToken(),
                ],
            ],
        ];
    }

    /**
     * @return MenuResponse
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     * @throws \Throwable
     */
    public function getAction(): MenuResponse
    {
        return (new MenuFactory())->createMenuService()->get();
    }
}
