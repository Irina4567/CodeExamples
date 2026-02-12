<?php

declare(strict_types = 1);

namespace Example\Api\Product\Domain\Entity;

use Bitrix\Iblock\Elements\EO_ElementGoods;
use Example\Api\Common\Domain\Entity\Product as CommonProduct;
use Example\Api\Common\Domain\Entity\SimpleProduct;
use Example\Api\Configuration;
use Example\Api\Product\Domain\ValueObject\ProductImage;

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

        $photoIds = array_values(array_filter($entity->require('PHOTOS')->getValueList()));

        $angles = Configuration::getPhotosAnglesForCard();

        if ($angles)
        {
            $photoIds = array_intersect_key($photoIds, array_flip($angles));
        }

        foreach ($photoIds as $photoId)
        {
            $product->addImage(new ProductImage($photoId));
        }

        return $product;
    }
}