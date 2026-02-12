<?php

declare(strict_types = 1);

namespace Example\Api\Product\Infrastructure\Repository;

use Bitrix\Iblock\Elements\ElementGoodsTable;
use Bitrix\Iblock\Elements\ElementOffersTable;
use CIBlockPropertyTools;
use Example\Base\Component\Tools;
use Example\Api\Common\Infrastructure\Repository\ProductRepository as CommonProductRepository;
use Example\Api\Product\Application\Factory\ProductFactory;
use Example\Api\Product\Domain\Entity\Product;
use Example\Api\Product\Domain\Repository\ProductRepositoryInterface;

class ProductRepository extends CommonProductRepository implements ProductRepositoryInterface
{
    /**
     * @var ProductFactory
     */
    private $factory;

    /**
     * ProductRepository constructor.
     *
     * @param ProductFactory $factory
     *
     * @throws \Bitrix\Main\LoaderException
     */
    public function __construct(ProductFactory $factory)
    {
        parent::__construct();

        $this->factory = $factory;
    }

    /**
     * @param array $skus
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\SystemException
     * @throws \Throwable
     */
    final public function getProductIdsBySKUs(array $skus): array
    {
        if (!empty($skus))
        {
            $query = ElementGoodsTable::query()->setSelect(['ID', 'XML_ID'])->whereIn('XML_ID', $skus);

            $elements = self::getCachedQuery($query, self::CACHE_TTL_HOUR)->fetchAll();

            return array_column($elements, 'ID', 'XML_ID');
        }

        return [];
    }


    /**
     * @param array $skus
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\SystemException
     * @throws \Throwable
     */
    final public function getProductIdsBySkuIds(array $skuIds): array
    {
        if (!empty($skuIds))
        {
            $query = ElementOffersTable
                ::query()
                ->addSelect(CIBlockPropertyTools::CODE_SKU_LINK . '.VALUE', CIBlockPropertyTools::CODE_SKU_LINK . '_VALUE')
                ->addSelect('SKU_ID.VALUE', 'SKU_ID_VALUE')
                ->whereNotNull(CIBlockPropertyTools::CODE_SKU_LINK . '.VALUE')
                ->whereIn('SKU_ID.VALUE', $skuIds);

            $elements = self::getCachedQuery($query, self::CACHE_TTL_HOUR)->fetchAll();

            $result = [];
            foreach ($elements as $element)
            {
                $result[(int)$element['SKU_ID_VALUE']] = (int)$element[CIBlockPropertyTools::CODE_SKU_LINK . '_VALUE'];
            }

            return $result;
        }

        return [];
    }

    /**
     * @param array $articles
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\SystemException
     * @throws \Throwable
     */
    final public function getProductIdsByArticles(array $articles): array
    {
        if (!empty($articles))
        {
            $query = ElementGoodsTable::query()->setSelect(['ID', 'ARTICLE_VALUE' => 'ARTICLE.VALUE'])->whereIn('ARTICLE.VALUE', $articles);

            $elements = self::getCachedQuery($query, self::CACHE_TTL_HOUR)->fetchAll();

            return array_column($elements, 'ID', 'ARTICLE_VALUE');
        }

        return [];
    }

    /**
     * @inheritDoc
     *
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     * @throws \Throwable
     */
    final public function getProductEntitiesByIds(array $productIds, array $storesId = [], $active = true): array
    {
        $products = [];

        if ($productIds)
        {
            $elements = $this->getProductsByIds($productIds, [], $active);

            if ($elements->count())
            {
                // todo: $elements->getIdList() если нужно будет вернуть размеры для связанных товаров https://corp.Example.ru/workgroups/group/261/tasks/task/view/296307/

                $offers = $this->getOffersByProductIds($productIds, $storesId);

                $offersMap = [];

                foreach ($offers as $offer)
                {
                    $productId = $offer->require(CIBlockPropertyTools::CODE_SKU_LINK)->requireValue();

                    $offersMap[$productId][] = $offer;
                }

                foreach ($productIds as $id)
                {
                    try
                    {
                        if ($elements->hasByPrimary($id))
                        {
                            $product = $this->factory->createProductFromOrmEntity($elements->getByPrimary($id));
                            
                            $products[$id] = $product;
                        }
                    }
                    catch (\Exception $e)
                    {
                    }
                }
            }
        }

        return $products;
    }

    /**
     * @param array $barcodes
     *
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     * @throws \Throwable
     */
    public function getBarcodes(array $barcodes): array
    {
        $offers = $barcodes ? self::getCachedQuery(
            ElementOffersTable
                ::query()
                ->setSelect(['ID', 'BARCODES.VALUE', CIBlockPropertyTools::CODE_SKU_LINK . '.VALUE'])
                ->where($this->getOfferCondition())
                ->whereNotNull(CIBlockPropertyTools::CODE_SKU_LINK . '.VALUE')
                ->whereIn('BARCODES.VALUE', $barcodes)
                ->setOrder(['ID' => 'ASC']),
            self::CACHE_TTL_HOUR
        )->fetchCollection() : ElementOffersTable::createCollection();

        $result = [];

        if ($offers && $offers->count())
        {
            foreach ($offers as $offer)
            {
               foreach ($offer->require('BARCODES') as $barcode)
               {
                   $code = $barcode->requireValue();

                   $key = array_search($code, $barcodes, false);

                    if ($key !== false)
                    {
                        $result[] = $this->factory->createBarcode(
                            $code,
                            $offer->require(CIBlockPropertyTools::CODE_SKU_LINK)->requireValue(),
                            $offer->getId()
                        );

                        unset($barcodes[$key]);
                    }
               }
            }
        }

        return $result;
    }


    /**
     * @param array $barcodesBoxes
     *
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     * @throws \Throwable
     */
    public function getBarcodesBoxes(array $barcodesBoxes): array
    {
        $result = [];

        $products = self::getCachedQuery(
                ElementGoodsTable
                    ::query()
                    ->setSelect(['ID', 'BOX_BARCODES.VALUE'])
                    ->whereIn('BOX_BARCODES.VALUE', $barcodesBoxes),
                self::CACHE_TTL_HOUR
            )->fetchAll();


        if (Tools::isNonEmptyArray($products))
        {
            foreach ($products as $product)
            {
                $result[] = $this->factory->createBarcodeBox(
                    $product['IBLOCK_ELEMENTS_ELEMENT_GOODS_BOX_BARCODES_VALUE'],
                    (int) $product['ID']
                );
            }
        }

        return $result;
    }
}