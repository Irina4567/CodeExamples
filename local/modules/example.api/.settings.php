<?php

declare(strict_types=1);

use Bitrix\Main\Loader;
use Example\Base\Globals;
use Example\Api\Common\Domain;
use Bitrix\Main\DI\ServiceLocator;

return [
    'controllers' => [
        'value' => [
            'namespaces' => [
                '\\Example\\Api\\Controller' => 'v1',
            ],
            'defaultNamespace' => '\\Example\\Api\\Controller',
            'restIntegration' => [
                'enabled' => true,
            ],
        ],
        'readonly' => true,
    ],
    'services' => [
        'value' => [
            'example.api.common.service.location' => [
                'className' => \Example\Api\Common\Domain\Service\LocationService::class,
                'constructorParams' => static function (): array
                {
                    return [
                        ServiceLocator::getInstance()->get('example.api.common.repository.city'),
                        ServiceLocator::getInstance()->get('example.api.store.repository.store')
                    ];
                }
            ],
            'example.api.store.repository.store' => [
                'className' => \Example\Api\Store\Infrastructure\Repository\StoreRepository::class
            ],
            'example.api.common.repository.store.product' => [
                'className' => \Example\Api\Common\Domain\Repository\StoreProductRepository::class
            ],
            'example.api.common.repository.city' => [
                'className' => \Example\Api\Common\Domain\Repository\CityRepository::class
            ],
            'example.api.common.repository.userfield' => [
                'className' => \Example\Api\Common\Domain\Repository\UserFieldRepository::class
            ],
            'example.api.user.repository.user' => [
                'className' => \Example\Api\User\Domain\Repository\UserRepository::class,
            ],
            'example.api.review.repository' => [
                'className' => \Example\Api\Review\Infrastructure\Repository\ReviewRepository::class
            ],
            'example.api.review.likes.repository' => [
                'className' => \Example\Api\Review\Infrastructure\Repository\ReviewLikesRepository::class,
                'constructorParams' => static function (): array
                {
                    Loader::requireModule('example.base');

                    $userId = Globals::getUser()->GetID();

                    return [(int)$userId];
                }
            ],
            'example.api.review.dislikes.repository' => [
                'className' => \Example\Api\Review\Infrastructure\Repository\ReviewDislikesRepository::class,
                'constructorParams' => static function (): array
                {
                    Loader::requireModule('example.base');

                    $userId = Globals::getUser()->GetID();

                    return [(int)$userId];
                }
            ],
            'example.api.common.repository.section' => [
                'className' => \Example\Api\Common\Domain\Repository\SectionRepository::class,
            ],
            'example.api.common.repository.product' => [
                'className' => \Example\Api\Common\Infrastructure\Repository\ProductRepository::class,
            ],
            'example.api.product.filter.service' => [
                    'className' => \Example\Api\Filter\Application\Factory\FilterFactory::class
            ],
            'example.shop.api.actions.repository' => [
                'className' => \Example\Api\Actions\Infrastructure\Repository\ActionsRepository::class
            ],
            'example.shop.api.blocks.repository' => [
                'className' => \Example\Api\Actions\Infrastructure\Repository\BlocksRepository::class
            ],
        ],
        'readonly' => true,
    ],
];
