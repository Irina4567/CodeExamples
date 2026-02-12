<?php

namespace Example\Api\Review\Infrastructure\Event;

use Bitrix\Iblock\Elements\ElementGoodsTable;
use Bitrix\Iblock\Elements\ElementReviewsTable;
use Bitrix\Iblock\Elements\EO_ElementGoods;
use Bitrix\Main\EventManager;
use Example\Api\Configuration;
use Example\Api\Review\Infrastructure\Repository\ReviewRepository;

/**
 * Class Edit
 * @package Example\Api\Review\Infrastructure\Event
 */
class Edit
{
    public static function listen(): void
    {
        $manager = EventManager::getInstance();
        $manager->addEventHandler('iblock', 'OnAfterIBlockElementUpdate', [self::class, 'onAfterIBlockElementUpdate']);
        $manager->addEventHandler('iblock', 'OnAfterIBlockElementAdd', [self::class, 'onAfterIBlockElementUpdate']);
    }

    /**
     * @param array $fields
     *
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public static function onAfterIBlockElementUpdate(array &$fields): void
    {
        $reviewsIblockId = ElementReviewsTable::createObject()->getIblockId();

        if ($fields['IBLOCK_ID'] != $reviewsIblockId)
        {
            return;
        }

        $review = ElementReviewsTable::query()
            ->addSelect('ID')
            ->addSelect('PRODUCT_ID.*')
            ->where('ID', $fields['ID'])
            ->fetchObject();

        $repository = new ReviewRepository();

        if ($review->getProductId() && $review->getProductId()->getValue())
        {
            $product = ElementGoodsTable::getById($review->getProductId()->getValue())->fetchObject();

            if ($product instanceof EO_ElementGoods)
            {
                if ($product->entity->hasField('REVIEWS_COUNT') && $product->entity->hasField('REVIEWS_RATE'))
                {
                    $summary = $repository->getSummary($product->getId());

                    \CIBlockElement::SetPropertyValuesEx(
                        $product->getId(),
                        Configuration::getCatalogIblockId(),
                        [
                            'REVIEWS_COUNT' => (int) $summary['info']['total'],
                            'REVIEWS_RATE' => (float) $summary['info']['totalRate']
                        ]
                    );

                    \CIBlock::clearIblockTagCache(Configuration::getCatalogIblockId());
                }
            }
        }
    }
}