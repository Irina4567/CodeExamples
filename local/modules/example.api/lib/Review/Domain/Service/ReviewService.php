<?php

declare(strict_types = 1);

namespace Example\Api\Review\Domain\Service;

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Error;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Result;
use Bitrix\Main\UI\PageNavigation;
use Example\Api\Review\Domain\ValueObject\ReviewsItem;
use Example\Api\Review\Domain\Repository\ReviewRepositoryInterface;
use Bitrix\Iblock\PropertyTable;
use Example\Api\Review\Application\DTO\FilterDTO;

class ReviewService
{
    /**
     * @var int
     */
    private const MAX_FILE_SIZE = 10485760;

    /**
     * @var ReviewRepositoryInterface
     */
    private $reviewRepository;

    /**
     * @var bool
     */
    private $rateEnum;
    
    /**
     * @var string
     */
    private $rateName;

    /**
     * ReviewService constructor.
     */
    public function __construct()
    {
        $this->reviewRepository = ServiceLocator::getInstance()->get('Example.api.review.repository');
        $propsList = $this->reviewRepository->getProps();
        $this->rateEnum =  $propsList['RATE'] && $propsList['RATE']->getRefEntity()->hasField('ITEM');
        $this->rateName = $this->rateEnum ? 'RATE.ITEM.XML_ID' : 'RATE.VALUE';
    }

    /**
     * @param int $productId
     * @param array $payload
     * @return Result
     */
    public function addReview(int $productId, array $payload): Result
    {
        $result = new Result();

        try
        {
            $this->validateAddData($payload, $result);

            if ($result->isSuccess())
            {
                $resultAdd = $this->reviewRepository->addReview($productId, $payload);

                if($resultAdd)
                {
                    $result->setData([
                        'message' => Loc::getMessage('Example_API_REVIEW_SUCCESS_MESSAGE'),
                        'description' => Loc::getMessage('Example_API_REVIEW_SUCCESS_DESCRIPTION')
                    ]);
                }
            }
        }
        catch (\Exception $e)
        {
            $result->addError(new Error($e->getMessage()));
        }

        return $result;
    }

    /**
     * @param array  $inputData
     * @param Result $result
     *
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    private function validateAddData(array $inputData, Result $result) : void
    {
        $requiredFields = [
            'rate' => Loc::getMessage('Example_API_REVIEW_FIELD_INPUT_REQUIRED_ERROR', ['#FIELD#' => 'rate']),
            'mindboxUserId' => Loc::getMessage('Example_API_REVIEW_FIELD_INPUT_REQUIRED_ERROR', ['#FIELD#' => 'mindboxUserId']),
            'comment' => Loc::getMessage('Example_API_REVIEW_FIELD_INPUT_REQUIRED_ERROR', ['#FIELD#' => 'comment']),
            'productId' => Loc::getMessage('Example_API_REVIEW_FIELD_INPUT_REQUIRED_ERROR', ['#FIELD#' => 'productId']),
        ];

        $fieldsLength = [
            'comment' => 2000
        ];

        foreach ($requiredFields as $fieldCode => $fieldError)
        {
            if (empty($inputData[$fieldCode]))
            {
                $result->addError(new Error($fieldError, $fieldCode, ['field' => $fieldCode]));
            }

            if (isset($fieldsLength[$fieldCode]) && !empty($inputData[$fieldCode])
                && strlen($inputData[$fieldCode]) > $fieldsLength[$fieldCode])
            {
                $result->addError(
                    new Error(
                        Loc::getMessage('Example_API_REVIEW_FIELD_INPUT_LENGTH_ERROR'),
                        $fieldCode,
                        ['field' => $fieldCode, 'length' => $fieldsLength[$fieldCode]]
                    ));
            }
        }

        $allProperties = $this->reviewRepository->getAllProperties();

        foreach ($allProperties as $propertyCode => $property)
        {
            $propertyCode = $property['hint'] ?: $propertyCode;

            if ($property['isRequired'] && empty($inputData[$propertyCode]))
            {
                $result->addError(new Error(Loc::getMessage('Example_API_REVIEW_FIELD_INPUT_REQUIRED_ERROR', ['#FIELD#' => $property['name']]),
                    $propertyCode, ['field' => $propertyCode]));
            }

            if (empty($inputData[$propertyCode]))
            {
                continue;
            }

            $error = false;

            switch ($property['type'])
            {
                case PropertyTable::TYPE_LIST:

                    if ($property['isMultiple'] && is_array($inputData[$propertyCode]))
                    {
                        foreach ($inputData[$propertyCode] as $value)
                        {
                            if (!in_array($value, array_keys($property['items'])))
                            {
                                $error = true;
                            }
                        }
                    }
                    else
                    {
                        if ($propertyCode == 'rate')
                        {
                            $valueRate = $inputData[$propertyCode];

                            $inputData[$propertyCode] = current(array_filter($property['items'], function($item) use ($valueRate) {
                                return $item['xmlId'] === 'rate_' . $valueRate;
                            }))['id'];
                        }

                        if (!in_array($inputData[$propertyCode], array_keys($property['items'])))
                        {
                            $error = true;
                        }
                    }

                    break;

                case PropertyTable::TYPE_FILE:

                    if ($property['isMultiple'] && is_array($inputData[$propertyCode]))
                    {
                        foreach ($inputData[$propertyCode] as $image)
                        {
                            $error = \CFile::CheckImageFile($image, self::MAX_FILE_SIZE);

                            if ($error)
                            {
                                $error = true;
                            }
                        }
                    }
                    else
                    {
                        $error = \CFile::CheckImageFile($inputData[$propertyCode], self::MAX_FILE_SIZE);

                        if ($error)
                        {
                            $error = true;
                        }
                    }

                    break;

                case PropertyTable::TYPE_NUMBER:

                    if ($property['isMultiple'] && is_array($inputData[$propertyCode]))
                    {
                        foreach ($inputData[$propertyCode] as $value)
                        {
                            if (!is_numeric($value))
                            {
                                $error = true;
                            }
                        }
                    }
                    else
                    {
                        if (!is_numeric($inputData[$propertyCode]))
                        {
                            $error = true;
                        }
                    }
            }

            if ($error)
            {
                $result->addError(new Error(Loc::getMessage('Example_API_REVIEW_FIELD_INPUT_ERROR', ['#FIELD#' => $property['name']]),
                    $propertyCode, ['field' => $propertyCode]));
            }
        }
    }

    /**
     * @param int $productId
     * @param PageNavigation $nav
     * @return Result
     */
    public function getProductReviews(int $productId, PageNavigation $nav, FilterDTO $filterDTO) : Result
    {
        $result = new Result();

        try
        {
            $filter = $this->getFilterReviews($filterDTO);
            $filter[] = [
                    'PRODUCT_ID.VALUE' => $productId,
                    'STATUS.ITEM.XML_ID' => 'published'
            ];
            
            $sort = $this->getSortReviews($filterDTO);

            $collection = $this->reviewRepository->getList($nav, $filter, $sort);

            $items = [];

            foreach ($collection as $item)
            {
                $items[] = ReviewsItem::createFromORMEntity($item)->jsonSerialize();
            }

            $result->setData($items);
        }
        catch (\Exception $e)
        {
            $result->addError(new Error($e->getMessage()));
        }

        return $result;
    }

    /**
     * @param PageNavigation $nav
     * @param int $userMindboxId
     * @return Result
     */
    public function getUserReviewListByUserMindboxId(PageNavigation $nav, int $userMindboxId, $filterDTO) : Result
    {
        $result = new Result();

        try
        {
            $filter = $this->getFilterReviews($filterDTO);

            if(!empty($userMindboxId))
            {
                $filter[] = ['MINDBOX_USER_ID.VALUE' => $userMindboxId];
            }

            $sort = $this->getSortReviews($filterDTO);

            $collection = $this->reviewRepository->getList($nav, $filter, $sort);

            $items = [];

            foreach ($collection as $item)
            {
                $items[] = ReviewsItem::createFromORMEntity($item)->jsonSerialize();
            }

            $result->setData($items);
        }
        catch (\Exception $e)
        {
            $result->addError(new Error($e->getMessage()));
        }

        return $result;
    }

    /**
     * @param FilterDTO $filterDTO
     * @param int|null $userId
     * @return array
     */
    protected function getFilterReviews(FilterDTO $filterDTO): array
    {
        $filter = [];
        
        if (!empty($filterDTO->rate))
        {
            if ($this->rateEnum)
            {
                $filter[] = ['>=' . $this->rateName => 'rate_'.$filterDTO->rate];
            }
            else
            {
                $filter[] = ['>=' . $this->rateName => $filterDTO->rate];
            }
        }
        
        return $filter;
    }
    
    /**
     * @param FilterDTO $filterDTO
     * @return array
     */
    protected function getSortReviews(FilterDTO $filterDTO): array
    {
        $sort = [];
        
        if(!empty($filterDTO->sortBy))
        {
            switch ($filterDTO->sortBy)
            {
                case 'rate':
                    $sort[$this->rateName] = $filterDTO->sortDir;
                    break;
                case 'date':
                    $sort['DATE_CREATE'] = $filterDTO->sortDir;
                    break;
            }
        }
        
        return $sort;
    }
}
