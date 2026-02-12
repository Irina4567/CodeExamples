<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\Entity;

use Bitrix\Iblock\Elements\EO_ElementGoods;
use Example\Api\Common\Domain\Entity\Product as CommonProduct;
use Example\Api\Common\Domain\Entity\SimpleProduct;
use Example\Api\Detail\Domain\ValueObject\ProductImage;
use Example\Api\Detail\Domain\ValueObject\ProductLargeImage;
use Example\Api\Detail\Domain\ValueObject\ProductThumbnail;

/**
 * Class Product
 *
 * @package Example\Api\Detail\Domain\Entity
 */
class Product extends CommonProduct
{
    /**
     * @param EO_ElementGoods $entity
     * @param array|null      $section
     *
     * @return SimpleProduct
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\SystemException
     */
    public static function createFromOrmEntity(EO_ElementGoods $entity, array $section = null): SimpleProduct
    {
        $product = parent::createFromOrmEntity($entity, $section);

        foreach (array_filter($entity->require('PHOTOS')->getValueList()) as $photoId)
        {
            $product->addThumbnail(new ProductThumbnail($photoId));
            $product->addImage(new ProductImage($photoId));
            $product->addLargeImage(new ProductLargeImage($photoId));
        }

        return $product;
    }
}