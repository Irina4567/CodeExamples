<?php

declare(strict_types=1);

namespace Example\Api;

use Bitrix\Main\ArgumentNullException;
use Bitrix\Main\ArgumentOutOfRangeException;
use Bitrix\Main\Config\Configuration as MainConfiguration;
use Bitrix\Main\LoaderException;
use Example\Api\Common\Domain\ValueObject\CatalogUrl as ApiCatalogUrl;
use Bitrix\Main\Config\Option;
use Example\Api\Filter\Domain\ValueObject\Sort;
use Example\Base\Monolog\Manager;

/**
 * Class Configuration
 *
 * @package Example\Api
 */
final class Configuration extends \Example\Base\Configuration
{
    public static function moduleId(): string
    {
        return 'Example.api';
    }

    /**
     * @param string $suffix
     */
    public static function getLogger(string $suffix = ''): Manager
    {
        return Manager::getLogger(self::moduleId() . $suffix);
    }

    public static function getCatalogIblockId(): int
    {
       return 2;
    }

    public static function getOffersIblockId(): int
    {
        return 3;
    }

    public static function getReviewPageElementCount(): int
    {
        return (int) Option::get(self::moduleId(), 'reviews_paginate_limit', 10);
    }

    public static function getActionsPageElementCount(): int
    {
        return (int) Option::get(self::moduleId(), 'actions_paginate_limit', 10);
    }

    public static function getShopsPageElementCount(): int
    {
        return (int) Option::get(self::moduleId(), 'shops_paginate_limit', 10);
    }

    public static function getCatalogPageElementCount(): int
    {
        return (int) Option::get(self::moduleId(), 'catalog_paginate_limit', 10);
    }

    public static function getSearchPageElementCount(): int
    {
        return (int) Option::get(self::moduleId(), 'search_paginate_limit', 10);
    }

    /**
     * Сортировка по умолчанию
     * @return string
     */
    public static function getDefaultCatalogSort(): string
    {
        return Option::get(self::moduleId(), 'catalog_default_sort', 'actual-asc');
    }

    /**
     * @return string
     * @throws LoaderException
     */
    public static function getCatalogDetailUrlFormat(): string
    {
        return ApiCatalogUrl::DETAIL;
    }

    /**
     * @return bool
     */
    public static function useTopSectionInCatalogUrlFormat(): bool
    {
        return true;
    }

    /**
     * @return string
     * @throws ArgumentNullException
     * @throws ArgumentOutOfRangeException
     */
    public static function getLocationCookieName(): string
    {
        return Option::get(self::moduleId(), 'location_cookie_name', 'GEO');
    }

    public static function getFrontendUrl(): string
    {
        return Option::get(self::moduleId(), 'frontend_url', '/');
    }

    /**
     * @return bool
     */
    public static function getApiTokenState(): bool
    {
        return Option::get(self::moduleId(), 'api_token_state', false) === 'Y';
    }

    /**
     * @return string
     */
    public static function getApiTokenValue(): string
    {
        return Option::get(self::moduleId(), 'api_token_value', false);
    }

    /**
     * @return array
     */
    public static function getFilterExcludedStoreIds(): array
    {
        $config = MainConfiguration::getInstance()->get(self::moduleId());

        return (array)$config['filter']['exclude_store_ids'] ?: [];
    }

    /**
     * @return array
     */
    public static function getFilterSortingOrder(): array
    {
        return [
            Sort::CREATED_DESC    => 'По дате добавления',
            Sort::UPDATED_ASC     => 'По популярности',
            Sort::PRICE_ASC     => 'Цена по возрастанию',
            Sort::PRICE_DESC    => 'Цена по убыванию',
        ];
    }

    /**
     * @return array
     */
    public static function getFilterSortingMap(): array
    {
        return [
            Sort::ACTUAL => Sort::ACTUAL_ASC,
            Sort::CREATED => Sort::POPULAR_ASC,
            'show-counter' => Sort::POPULAR_ASC,
        ];
    }

    /**
     * @return array
     * @throws LoaderException
     */
    public static function getFilterBasicSort(): array
    {
        return [
            'SECTIONS' => 0,
            'STORES' => 1,
            'PRICE' => 2,
            'DISCOUNT' => 3,
        ];
    }

    /**
     * @return array
     */
    public static function getFilterPropertiesParams(): array
    {
        return [
            'PRICE'    => ['SORT' => 12],
            'DISCOUNT' => ['SORT' => 10],
            'STORES'   => ['SORT' => 11],
        ];
    }

    /**
     * @return bool
     */
    public static function isFilterByStoresEnabled(): bool
    {
        return false;
    }

    /**
     * @return bool
     */
    public static function clearSingleParamFilter(): bool
    {
        return Option::get(self::moduleId(), 'clear_single_param_filter', false) === 'Y';
    }

    /**
     * @return int[]
     */
    public static function getPhotosAnglesForCard(): array
    {
        return [0, 1];
    }

    /**
     * @return bool
     */
    public static function isFilterSectionsTreeEnabled(): bool
    {
        return false;
    }

    /**
     * @return int
     */
    public static function widthDefaultImageApp(): int
    {
        return (int) Option::get(self::moduleId(), 'width_image_default_app', 500);
    }

    /**
     * @return int
     */
    public static function heightDefaultImageApp(): int
    {
        return (int) Option::get(self::moduleId(), 'height_image_default_app', 500);
    }

    /**
     * @return int
     */
    public static function widthImageProductApp(): int
    {
        return (int) Option::get(self::moduleId(), 'width_image_product_app', 500);
    }

    /**
     * @return int
     */
    public static function heightImageProductApp(): int
    {
        return (int) Option::get(self::moduleId(), 'height_image_product_app', 500);
    }

    /**
     * @return int
     */
    public static function widthImageLargeProductApp(): int
    {
        return (int) Option::get(self::moduleId(), 'width_image_large_product_app', 500);
    }

    /**
     * @return int
     */
    public static function heightImageLargeProductApp(): int
    {
        return (int) Option::get(self::moduleId(), 'height_image_large_product_app', 500);
    }

    /**
     * @return int
     */
    public static function widthImageThumbnailProductApp(): int
    {
        return (int) Option::get(self::moduleId(), 'width_image_thumbnail_product_app', 500);
    }

    /**
     * @return int
     */
    public static function heightImageThumbnailProductApp(): int
    {
        return (int) Option::get(self::moduleId(), 'height_image_thumbnail_product_app', 500);
    }

    /**
     * @return int
     */
    public static function widthImageSectionApp(): int
    {
        return (int) Option::get(self::moduleId(), 'width_image_section_app', 500);
    }

    /**
     * @return int
     */
    public static function heightImageSectionApp(): int
    {
        return (int) Option::get(self::moduleId(), 'height_image_section_app', 500);
    }

    /**
     * @return int
     */
    public static function widthImageSmallSectionApp(): int
    {
        return (int) Option::get(self::moduleId(), 'width_image_small_section_app', 500);
    }

    /**
     * @return int
     */
    public static function heightImageSmallSectionApp(): int
    {
        return (int) Option::get(self::moduleId(), 'height_image_small_section_app', 500);
    }

    /**
     * @return array
     */
    public static function getColorListByStatusIdReview(): array
    {
       return [
           'check' => '#F4AF17',
           'published' => '#3CA342',
           'blocked' => '#787C8B'

       ];
    }
}