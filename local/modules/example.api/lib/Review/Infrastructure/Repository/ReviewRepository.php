<?php

declare(strict_types = 1);

namespace Example\Api\Review\Infrastructure\Repository;

use Bitrix\Iblock\Elements\ElementGoodsTable;
use Bitrix\Iblock\Elements\ElementOffersTable;
use Bitrix\Iblock\Elements\ElementReviewsTable;
use Bitrix\Iblock\Elements\EO_ElementColors;
use Bitrix\Iblock\Elements\EO_ElementGoods;
use Bitrix\Iblock\Elements\EO_ElementGoods_Collection;
use Bitrix\Iblock\ORM\Fields\PropertyReference;
use Bitrix\Iblock\ORM\PropertyValue;
use Bitrix\Iblock\PropertyEnumerationTable;
use Bitrix\Iblock\PropertyTable;
use Bitrix\Main\UserTable;
use Bitrix\Main\DB;
use Bitrix\Main\Engine\Response\Converter;
use Bitrix\Main\Error;
use Bitrix\Main\Event;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ObjectException;
use Bitrix\Main\ObjectNotFoundException;
use Bitrix\Main\ORM\Fields\Field;
use Bitrix\Main\ORM\Objectify\EntityObject;
use Bitrix\Main\Result;
use Bitrix\Main\UI\PageNavigation;
use Bitrix\Iblock\Elements\EO_ElementReviews;
use Bitrix\Iblock\ORM\Fields\PropertyOneToMany;
use Example\Api\Common\Domain\ValueObject\Color;
use Example\Base\Component\Modules;
use Example\Api\Review\Domain\Repository\ReviewRepositoryInterface;
use Example\Api\Detail\Application\Factory\DetailFactory;
use Example\Base\Component\Tools;
use Example\Api\Configuration;

/**
 * Class ReviewRepository
 *
 * @package Example\Api\Review\Infrastructure\Repository
 */

class ReviewRepository implements ReviewRepositoryInterface
{
    use Modules;

    /**
     * @var string
     */
    const REVIEW_STATUS_CHECK = 'check';

    /**
     * @var array
     */
    private $fieldsList = [];

    /**
     * @var array
     */

    private $propsList = [];



    /**
     * ReviewRepository constructor.
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\SystemException
     */
    public function __construct()
    {
        $this->requiredModules();

        $collection = ElementReviewsTable::getEntity();

        /** @var Field $field */
        foreach ($collection->getFields() as $field)
        {
            if ($field instanceof PropertyReference || $field instanceof PropertyOneToMany)
            {
                $this->propsList[$field->getName()] = $field;
            }
            else
            {
                $this->fieldsList[$field->getName()] = $field;
            }
        }
    }

    /**
     * @return array
     */
    public function getFields(): array
    {
        return $this->fieldsList;
    }

    /**
     * @return array
     */
    public function getProps(): array
    {
        return $this->propsList;
    }

    /**
     * @return string[]
     */
    protected function listModules(): array
    {
        return ['iblock'];
    }

    /**
     * @return array
     */
    private function prepareSelect(): array
    {
        $defaultFields = ['ID', 'DATE_CREATE', 'IBLOCK_ID', 'PREVIEW_TEXT', 'NAME'];
        $addFields = array_keys($this->propsList);

        foreach ($this->propsList as $propCode => $propEntity)
        {
            if ($propEntity->getRefEntity()->hasField('ELEMENT'))
            {
                $addFields[] = $propCode . '.ELEMENT';
            }

            if ($propEntity->getRefEntity()->hasField('ITEM'))
            {
                $addFields[] = $propCode . '.ITEM';
            }
        }

        return array_merge($defaultFields, $addFields);
    }

    /**
     * @param int $productId
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    /**
     * @param int $productId
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getSummary(int $productId): array
    {
        $result = [];

        if ($productId > 0)
        {
            $itemsList = ElementReviewsTable::query()
                ->setSelect($this->prepareSelect())
                ->setFilter([
                    'ACTIVE' => 'Y',
                    'STATUS.ITEM.XML_ID' => 'published',
                    'PRODUCT_ID.VALUE' => $productId,
                ])
                ->fetchCollection();

            $accummulateData = [];

            foreach ($itemsList as $item)
            {
                $result['info']['total'] ++;

                if ($item->entity->hasField('RATE') && $item->getRate())
                {
                    $rateValue = $this->prepareRating($item->getRate());
                    $accummulateData['rate']['total'] += $rateValue;
                    $accummulateData['rate']['statistic'][$rateValue] +=1;
                }
            }

            if ($accummulateData['rate'])
            {
                $result['info']['totalRate'] = round($accummulateData['rate']['total'] / $result['info']['total'], 2);

                $result['info']['rateStatistic'] = $this->prepareRateStatistic($accummulateData['rate']['statistic']);
            }

            $iblockId = $item ? $item->getIblockId() : ElementReviewsTable::createObject()->getIblockId();

            $fields = $this->getListPropertiesValues($iblockId);

            foreach ($fields as $code => $field)
            {
                sort($field);

                $result['fields'][$code] = $field;
            }
        }

        return $result;
    }

    /**
     * @param array $statistic
     *
     * @return array
     */
    private function prepareRateStatistic(array $statistic): array
    {
        $result = [];

        for ($i = 1; $i <= 5; $i++)
        {
            $result[] = [
                'rate' => $i,
                'count' => isset($statistic[$i]) ? $statistic[$i] : 0
            ];
        }

        return $result;
    }

    /**
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getAllProperties(): array
    {
        $result = [];

        $iblockId = ElementReviewsTable::createObject()->getIblockId();

        $iterator = PropertyTable::query()
            ->setSelect(['*'])
            ->where('IBLOCK_ID', $iblockId)
            ->where('ACTIVE', true)
            ->fetchCollection();

        $listPropertiesIds = [];

        foreach ($iterator as $item)
        {
            $code = Converter::toJson()->process($item->getCode());
            $result[$code] = [
                'isRequired' => $item->getIsRequired(),
                'name' => $item->getName(),
                'code' => $code,
                'originalCode' => $item->getCode(),
                'type' => $item->getPropertyType(),
                'hint' => $item->getHint(),
                'isMultiple' => $item->getMultiple(),
            ];

            if ($item->getPropertyType() === PropertyTable::TYPE_LIST)
            {
                $listPropertiesIds[] = $item->getId();
            }
        }

        if (!empty($listPropertiesIds))
        {
            $listPropertiesValues = $this->getListPropertiesValues($iblockId, $listPropertiesIds);

            foreach ($listPropertiesValues as $propertyCode => $values)
            {
                $result[$propertyCode]['items'] = $values;
            }
        }

        return $result;
    }

    /**
     * @param int   $iblockId
     * @param array $propertyIds
     *
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    private function getListPropertiesValues(int $iblockId, $propertyIds = []): array
    {
        $result = [];

        $query = PropertyEnumerationTable::query()
            ->addSelect('PROPERTY.CODE')
            ->addSelect('ID')
            ->addSelect('VALUE')
            ->addSelect('XML_ID')
            ->where('PROPERTY.IBLOCK_ID', $iblockId)
            ->addOrder('SORT', 'asc');

        if (!empty($propertyIds))
        {
            $query->whereIn('PROPERTY.ID', $propertyIds);
        }

        $propsValuesList = $query->fetchCollection();

        foreach ($propsValuesList as $propsItem)
        {
            $code = Converter::toJson()->process($propsItem->getProperty()->getCode());
            $result[$code][$propsItem->getId()] = [
                'id' => $propsItem->getId(),
                'title' => $propsItem->getValue(),
                'xmlId' => $propsItem->getXmlId()
            ];
        }

        return $result;
    }

    /**
     * @param int   $productId
     * @param array $data
     *
     * @return bool
     * @throws DB\Exception
     * @throws ObjectException
     * @throws ObjectNotFoundException
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function addReview(int $productId, array $data): bool
    {
        $reviewObject = ElementReviewsTable::createObject();
        if (!($reviewObject instanceof EO_ElementReviews))
        {
            throw new ObjectException(Loc::getMessage('Example_API_REVIEW_REP_CANT_ADD'));
        }

        $productObject = ElementGoodsTable::getById($productId)->fetchObject();
        if (!($productObject instanceof EO_ElementGoods))
        {
            throw new ObjectNotFoundException(Loc::getMessage('Example_API_REVIEW_REP_PRODUCT_NF'));
        }

        $reviewObject->setName(Loc::getMessage('Example_API_REVIEW_REP_TITLE', ['#NAME#' => $productObject->getName(), '#XML_ID#' => $productObject->getXmlId()]));
        $reviewObject->setPreviewText($data['comment']);
        $reviewObject->setProductId(new PropertyValue($productId));
        $reviewObject->setUser(new PropertyValue($data['userId']));

        $allProperties = $this->getAllProperties();

        $multipleProperties = [];

        foreach ($allProperties as $propertyCode => $property)
        {
            $propertyCode = $property['hint'] ?: $propertyCode;

            $value = $data[$propertyCode];

            if ($propertyCode == 'rate')
            {
                $valueRate = $data[$propertyCode];

                $value = current(array_filter($property['items'], function($item) use ($valueRate) {
                    return $item['xmlId'] === 'rate_' . $valueRate;
                }))['id'];
            }

            if ($propertyCode == 'status')
            {
                $reviewStatusCheck = self::REVIEW_STATUS_CHECK;

                $value = current(array_filter($property['items'], function($item) use ($reviewStatusCheck) {
                    return $item['xmlId'] === $reviewStatusCheck;
                }))['id'];
            }

            if ($value !== null)
            {
                if ($property['isMultiple'])
                {
                    $multipleProperties[$propertyCode] = $property;
                }
                else
                {
                    $reviewObject->set($property['originalCode'], new PropertyValue($value));
                }
            }
        }

        $resultSave = $reviewObject->save();

        if ($resultSave->isSuccess())
        {
            $reviewObject->setXmlId($resultSave->getId());
        }

        $resultSave = $reviewObject->save();

        if (!$resultSave->isSuccess())
        {
            throw new DB\Exception(implode(', ', $resultSave->getErrorMessages()));
        }

        $event = new Event('Example.api', 'OnAfterReviewAdd',  $reviewObject->collectValues());
        $event->send();

        return $resultSave->isSuccess();
    }

    /**
     * @param array $filter
     * @param array $selectedFields
     *
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getElementByFilter(array $filter = [], array $selectedFields = []): array
    {
        $data = ElementReviewsTable::query()
            ->setSelect(array_merge([
                'ID',
                'IBLOCK_ID'
            ], $selectedFields))
            ->setFilter(array_merge([
                'ACTIVE' => 'Y',
                'STATUS.ITEM.XML_ID' => 'published'
            ], $filter))
            ->setLimit(1)
            ->exec()
            ->fetch();

        return $data !== false ? $data : [];
    }

    /**
     * @param PageNavigation $nav
     * @param array $filter
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getList(PageNavigation $nav, array $filter = [], ?array $sort = []): array
    {
        $result = [];

        $query = ElementReviewsTable::query()
            ->addSelect('ID')
            ->setFilter(array_merge([
                'ACTIVE' => 'Y',
            ], $filter))
            ->addOrder('ID', 'DESC')
            ->setLimit($nav->getLimit())
            ->setOffset($nav->getOffset())
            ->countTotal(true);

        $iterator = $query->exec();

        $nav->setRecordCount($iterator->getCount());

        $ids = array_column($iterator->fetchAll(), 'ID');

        if (empty($ids))
        {
            return $result;
        }

        $itemsList = ElementReviewsTable::query()
            ->setSelect($this->prepareSelect())
            ->setOrder($sort)
            ->whereIn('ID', $ids)
            ->setCacheTtl(300)
            ->fetchCollection();

        $allProperties = $this->getAllProperties();

        $detailFactory = new DetailFactory();

        foreach ($itemsList as $item)
        {
            $review = [
                'id' => $item->getId(),
                'title' => $item->getName(),
                'date' => $item->getDateCreate()->format('c'),
                'description' => $item->getPreviewText()
            ];

            $product = $detailFactory->createProductRepository()->getProductEntityById($item->getProductId()->getElement()->getId(), [], [])->jsonSerialize();

            if (Tools::isNonEmptyArray($product))
            {
                $review['productId'] = $product['id'];
                $review['productTitle'] = $product['title'];
                $review['productPrice'] = $product['priceFormatted'];
                $review['productImages'] = $product['images'];
            }

            foreach ($allProperties as $code => $property)
            {

                if (!empty($property['hint']))
                {
                    $code = $property['hint'];
                }

                if ($item->has($property['originalCode']))
                {
                    if ($code === 'rate' && $item->getRate())
                    {
                        $review[$code] = $this->prepareRating($item->getRate());

                        continue;
                    }

                    switch ($property['type'])
                    {
                        case PropertyTable::TYPE_LIST:

                            if ($property['isMultiple'])
                            {
                                $values = $item->get($property['originalCode']);

                                foreach ($values as $value)
                                {
                                    $review[$code][] = $value->getItem()->getValue();
                                }
                            }
                            else
                            {
                                $value = $item->get($property['originalCode']) ? $item->get($property['originalCode'])->getItem() : null;
                                $review[$code] = $value ? $value->getValue() : null;

                                if ($property['originalCode'] == 'STATUS' && !empty($review['status']))
                                {
                                    $textStatus = $review['status'];

                                    $review['statusId'] =  current(array_filter($property['items'], function($item) use ($textStatus) {
                                        return $item['title'] === $textStatus;
                                    }))['xmlId'];
                                }
                            }

                            break;

                        case PropertyTable::TYPE_FILE:

                            $value = $item->get($property['originalCode']);

                            if ($property['isMultiple'])
                            {
                                foreach ($value as $v)
                                {
                                    $review[$code][] = $v->getValue();
                                }
                            }
                            else
                            {
                                $review[$code] = $value ? $value->getValue() : null;
                            }

                            break;

                        case PropertyTable::TYPE_ELEMENT:

                            $prop = $item->get($property['originalCode']);

                            if ($prop instanceof EntityObject && $prop->entity->hasField('ELEMENT') && $prop->get('ELEMENT') !== null)
                            {
                                $propElement = $prop->get('ELEMENT');

                                if ($propElement instanceof EO_ElementColors)
                                {
                                    $review[$code] = array_merge(
                                        (new Color($propElement->getName(), [$propElement->getCode()]))->jsonSerialize(),
                                        ['id' => $propElement->getId()]
                                    );
                                }
                                else
                                {
                                    $review[$code] = $propElement->getId();
                                }
                            }
                            else
                            {
                                $review[$code] = $prop ? $prop->getValue() : null;
                            }

                            break;

                        case PropertyTable::TYPE_NUMBER:
                        case PropertyTable::TYPE_STRING:

                            $value = $item->get($property['originalCode']);
                            $review[$code] = $value ? $value->getValue() : null;

                            break;
                    }

                    $review[$code] = $review[$code] !== null ? $review[$code] : null;
                }
            }

            $result[] = $review;
        }

        return $result;
    }

    /**
     * @param $rate
     *
     * @return int
     */
    private function prepareRating($rate): int
    {
        if ($rate->entity->hasField('ITEM'))
        {
            return $rate->getItem()->getXmlId() ? (int) explode('_', $rate->getItem()->getXmlId(), 2)[1] : 5;
        }
        elseif ($rate->hasValue())
        {
            return (int) $rate->getValue();
        }

        return 5;
    }
}
