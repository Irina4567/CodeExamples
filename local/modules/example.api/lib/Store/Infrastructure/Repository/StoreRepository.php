<?php

declare(strict_types = 1);

namespace Example\Api\Store\Infrastructure\Repository;

use Bitrix\Catalog\StoreTable;
use Bitrix\Main\Application;
use Bitrix\Main\UI\PageNavigation;
use Example\Base\Component\Modules;
use Example\Api\Store\Domain\Repository\StoreRepositoryInterface;
use Bitrix\Iblock\Elements\ElementCitiesTable;
use Bitrix\Main\DI\ServiceLocator;
use Example\Api\Common\Domain\Repository\CityRepository;

/**
 * Class StoreRepository
 *
 * @package Example\Api\Review\Infrastructure\Repository
 */
class StoreRepository implements StoreRepositoryInterface
{
    use Modules;

    /**
     * @var int 1 hour
     */
    protected const CACHE_TTL_HOUR = 3600;

    /**
     * @var array
     */
    private static $stores = [];

    /**
     * @var array
     */
    private static $storesWithNonActive = [];
    
    /**
     * @var bool
     */
    private $useRuntimeCache = true;

    /**
     * @var CityRepository
     */
    private CityRepository $cityRepository;

    /**
     * StoreRepository constructor.
     *
     * @throws \Bitrix\Main\LoaderException
     */
    public function __construct(bool $useRuntimeCache = true)
    {
        $this->requiredModules();

        $this->useRuntimeCache = $useRuntimeCache;

        $this->cityRepository = ServiceLocator::getInstance()->get('Example.api.common.repository.city');
    }

    /**
     * @inheritDoc
     */
    protected function listModules(): array
    {
        return ['catalog'];
    }

    /**
     * @param int  $id
     *
     * @return array|null
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getById(int $id): ?array
    {
        $stores = $this->getAll(null, false);

        return $stores[$id] ?? null;
    }

    /**
     * @param string $guid
     * @return array|null
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getByGuid(string $guid): ?array
    {
        $stores = $this->getAll();

        foreach ($stores as $store)
        {
            if ($store['XML_ID'] === $guid)
            {
                return $store;
            }
        }

        return null;
    }

    /**
     * @param bool $isActiveStores
     * @param ?PageNavigation $nav
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getAll(?PageNavigation $nav = null, ?bool $isActiveStores = true): array
    {
        $cachedStoreContainer = $isActiveStores ? self::$stores : self::$storesWithNonActive;

        if (empty($cachedStoreContainer) || !$this->useRuntimeCache)
        {
            $cities = $this->cityRepository->getIdNameMap();

            $query = StoreTable::query()
                ->addSelect('*')
                ->addSelect('UF_*')
                ->addOrder('SORT', 'ASC')
                ->addOrder('TITLE', 'ASC')
                ->setCacheTtl(self::CACHE_TTL_HOUR)
                ->cacheJoins(true);

            if ($nav)
            {
                $query
                    ->setLimit($nav->getLimit())
                    ->setOffset($nav->getOffset())
                    ->countTotal(true);
            }

            if ($isActiveStores)
            {
                $query->where('ACTIVE', true);
            }

            $query
                ->whereNot('UF_CITY', false)
                ->whereNot('GPS_N', false)
                ->whereNot('GPS_S', false)
                ->whereNotNull('GPS_N')
                ->whereNotNull('GPS_S');

            $rows = $query->exec();
            if ($nav)
            {
                $nav->setRecordCount($rows->getCount());
            }

            $stores = [];

            foreach ($rows as $row)
            {
                $row['UF_CITY'] = $cities[$row['UF_CITY']] ?? null;
                $row['NAME'] = $row['TITLE'] ?: $row['DESCRIPTION'];

                $stores[$row['ID']] = $row;
            }

            $cachedStoreContainer = $stores;
        }

        Application::getInstance()->getTaggedCache()->registerTag('catalog_stores');

        return $cachedStoreContainer;
    }

    /**
     * @return array
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     */
    public function getCityStoresIdMap(): array
    {
        $storesByCities = [];

        $cities = $this->cityRepository->getIdNameMap();

        foreach ($this->getAll() as $store)
        {
            $city = $cities[$row['UF_CITY']] ?? null;
            if ($city)
            {
                $storesByCities[$city][] = $store['ID'];
            }
        }

        return $storesByCities;
    }
}