<?php

declare(strict_types=1);

namespace Example\Api\Store\Domain\Service;

use Bitrix\Main\DI\ServiceLocator;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Result;
use Bitrix\Main\UI\PageNavigation;
use Example\Api\Common\Domain\Exception\NotFoundException;
use Example\Api\Store\Infrastructure\Repository\StoreRepository;
use Example\Api\Store\Domain\Entity\ExtendedStore;
use Example\Api\Store\Domain\Entity\Store;
use Example\Api\Store\Domain\ValueObject\City;

/**
 * Class StoreService
 *
 * @package Example\Api\Store\Domain\Service
 */
class StoreService
{
    /**
     * @var StoreRepository
     */
    private $repository;

    /**
     * StoreService constructor.
     */
    public function __construct()
    {
        $this->repository = ServiceLocator::getInstance()->get('Example.api.store.repository.store');
    }

    /**
     * @param string $city
     *
     * @return Result
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function list(string $city, PageNavigation $nav): Result
    {
        $result = new Result();

        if ($city)
        {
            $city = new City(strtolower($city));
        }

        $stores = $this->repository->getAll($nav);
        $items = [];

        foreach ($stores as $item)
        {
            if (empty($item['UF_CITY']))
            {
                continue;
            }

            $itemCity = new City($item['UF_CITY']);

            if ($city && $city->getCode() !== $itemCity->getCode())
            {
                continue;
            }

            $items[] = Store::createFromArray($item)
                ->jsonSerialize();
        }

        $result->setData($items);
        return $result;
    }

    /**
     * @return Result
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function citiesList(PageNavigation $nav): Result
    {
        $result = new Result();

        $stores = $this->repository->getAll($nav);

        $items = [];

        foreach ($stores as $item)
        {
            if (empty($item['UF_CITY']))
            {
                continue;
            }

            $city = new City($item['UF_CITY']);

            if (in_array($city->getCode(), array_column($items, 'code')))
            {
                continue;
            }

            $items[] = $city->jsonSerialize();
        }

        $result->setData($items);

        return $result;
    }

    /**
     * @param string $guid
     * @return Result
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getByGuid(string $guid): Result
    {
        $result = new Result();

        $item = $this->repository->getByGuid($guid);

        if (!$item)
        {
            return $result;
        }

        $result->setData(Store::createFromArray($item)
            ->jsonSerialize());

        return $result;
    }

    /**
     * @param int $id
     * @return Result
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getById(int $id): Result
    {
        $result = new Result();

        $item = $this->repository->getById($id);

        if (!$item)
        {
            throw new NotFoundException(Loc::getMessage('Example_SHOP_API_SHOP_NOT_FOUND'));
        }

        $result->setData(Store::createFromArray($item)
            ->jsonSerialize());

        return $result;
    }
}
