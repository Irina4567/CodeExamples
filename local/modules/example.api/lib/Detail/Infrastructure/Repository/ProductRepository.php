<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Infrastructure\Repository;

use Bitrix\Catalog\CatalogViewedProductTable;
use Bitrix\Iblock\Elements\ElementOffersTable;
use Bitrix\Iblock\Elements\EO_ElementGoods;
use Bitrix\Iblock\Elements\ElementGoodsTable;
use Bitrix\Iblock\Elements\EO_ElementOffers;
use Bitrix\Iblock\PropertyTable;
use Bitrix\Main\ORM\Objectify\Collection;
use CSaleBasket;
use Example\Api\Common\Domain\ValueObject\Property;
use Example\Api\Common\Infrastructure\Repository\ProductRepository as CommonProductRepository;
use Example\Api\Detail\Application\Factory\DetailFactory;
use Example\Api\Detail\Domain\Entity\Product;
use Example\Api\Detail\Domain\Repository\ProductRepositoryInterface;

/**
 * Class ProductRepository
 *
 * @package Example\Api\Detail\Infrastructure\Repository
 */
class ProductRepository extends CommonProductRepository implements ProductRepositoryInterface
{
    /**
     * @var DetailFactory
     */
    private $factory;

    /**
     * ProductRepository constructor.
     *
     * @param DetailFactory $factory
     *
     * @throws \Bitrix\Main\LoaderException
     */
    public function __construct(DetailFactory $factory)
    {
        parent::__construct();

        $this->factory = $factory;
    }

    /**
     * @inheritDoc
     */
    protected function listModules(): array
    {
        return array_merge(parent::listModules(), ['sale']);
    }

    /**
     * @param EO_ElementGoods $element
     * @param array           $properties
     *
     * @return EO_ElementGoods
     */
    private function fillElementByProperties(EO_ElementGoods $element, array $properties): EO_ElementGoods
    {
        $fields = [];

        foreach ($properties as $code => $property)
        {
            switch ($property['PROPERTY_TYPE'])
            {
                case PropertyTable::TYPE_STRING:
                case PropertyTable::TYPE_NUMBER:
                    $fields[] = $code . '.VALUE';
                    break;

                case PropertyTable::TYPE_LIST:
                    $fields[] = $code . '.ITEM.VALUE';
                    break;

                case PropertyTable::TYPE_ELEMENT:
                    $fields[] = $code . '.ELEMENT.NAME';
                    $fields[] = $code . '.ELEMENT.ACTIVE';
                    break;

                case PropertyTable::TYPE_SECTION:
                    $fields[] = $code . '.SECTION.NAME';
                    break;
            }
        }

        if ($fields)
        {
            $element->fill($fields);
        }

        return $element;
    }

    /**
     * @param Product         $product
     * @param EO_ElementGoods $element
     * @param array           $properties
     *
     * @return Product
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\SystemException
     */
    private function fillProductProperties(Product $product, EO_ElementGoods $element, array $properties): Product
    {
        $this->fillElementByProperties($element, $properties);

        foreach ($properties as $code => $property)
        {
            $value = null;
            $valueId = null;

            $iblockProperty = $element->get($code);

            if ($iblockProperty)
            {
                switch ($property['PROPERTY_TYPE'])
                {
                    case PropertyTable::TYPE_STRING:
                    case PropertyTable::TYPE_NUMBER:
                        $value = $iblockProperty instanceof Collection
                            ? $iblockProperty->getValueList()
                            : $iblockProperty->getValue();
                        break;

                    case PropertyTable::TYPE_LIST:
                        if ($iblockProperty instanceof Collection)
                        {
                            $items = $iblockProperty->getItemList();

                            if ($items)
                            {
                                $value = [];

                                foreach ($items as $item)
                                {
                                    $value[] = $item->getValue();
                                }
                            }
                        }
                        else
                        {
                            $item = $iblockProperty->getItem();

                            if ($item)
                            {
                                $value = $item->getValue();
                            }
                        }
                        break;

                    case PropertyTable::TYPE_ELEMENT:
                        if ($iblockProperty instanceof Collection)
                        {
                            $propertyElements = $iblockProperty->getElementList();

                            if ($propertyElements)
                            {
                                $value = [];

                                foreach ($propertyElements as $propertyElement)
                                {
                                    if($propertyElement->getActive())
                                    {
                                        $value[] = $propertyElement->getName();
                                    }
                                }
                            }
                        }
                        else
                        {
                            $propertyElement = $iblockProperty->getElement();

                            if ($propertyElement && $propertyElement->getActive())
                            {
                                $value = $propertyElement->getName();
                                $valueId = $propertyElement->getId();
                            }
                        }
                        break;

                    case PropertyTable::TYPE_SECTION:
                        if ($iblockProperty instanceof Collection)
                        {
                            $propertySections = $iblockProperty->getSectionList();

                            if ($propertySections)
                            {
                                $value = [];

                                foreach ($propertySections as $propertySection)
                                {
                                    $value[] = $propertySection->getName();
                                }
                            }
                        }
                        else
                        {
                            $propertySection = $iblockProperty->getElement();

                            if ($propertySection)
                            {
                                $value = $propertySection->getName();
                            }
                        }
                        break;
                }
            }

            $product->addProperty(new Property($property['NAME'], $code, $value));
        }

        return $product;
    }

    /**
     * @inheritDoc
     *
     * @return Product|null
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     * @throws \Throwable
     */
    public function getProductEntityById(int $id, array $storesId, array $properties): ?Product
    {
        $productIds = [$id];

        if ($productIds)
        {
            $elements = $this->getProductsByIds($productIds,
                [
                    'PREVIEW_TEXT',
                    'PREVIEW_TEXT_TYPE',
                    'DETAIL_TEXT',
                    'DETAIL_TEXT_TYPE',
                ]
            );

            if ($elements->hasByPrimary($id))
            {
                $element = $elements->getByPrimary($id);

                $product = $this->fillProductProperties(
                    $this->factory->createProductFromOrmEntity($element),
                    $element,
                    $properties
                );

                return $product;
            }
        }

        return null;
    }

    /**
     * @param int $id
     *
     * @return EO_ElementOffers|null
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\SystemException
     * @throws \Throwable
     */
    public function getOfferElementById(int $id): ?EO_ElementOffers
    {
        $element = self::getCachedQuery(
            ElementOffersTable
                ::query()
                ->setSelect(['ID'])
                ->where($this->getOfferCondition())
                ->where('ID', '=', $id)
                ->setLimit(1),
            self::CACHE_TTL_HOUR
        )->fetchObject();

        if ($element instanceof EO_ElementOffers)
        {
            return $element;
        }

        return null;
    }

    /**
     * @inheritDoc
     */
    public function addToViewedHistory(int $productId): void
    {
        CatalogViewedProductTable::refresh($productId, (int)CSaleBasket::GetBasketUserID(), SITE_ID, $productId);
    }
}
