<?php

declare(strict_types = 1);

namespace Example\Api\Menu\Application\Factory;

use Bitrix\Iblock\Elements\EO_ElementCollections;
use Bitrix\Main\DI\ServiceLocator;
use Example\Api\Common\Domain\Repository\SectionRepository;
use Example\Api\Menu\Domain\Entity\SubSection;
use Example\Api\Menu\Domain\Entity\SubSubSection;
use Example\Api\Menu\Domain\Entity\TopSection;
use Example\Api\Menu\Domain\Service\MenuService;
use Example\Base\Component\Modules;

/**
 * Class MenuFactory
 *
 * @package Example\Api\Menu\Application\Factory
 */
class MenuFactory
{
    use Modules;

    /**
     * @throws \Bitrix\Main\LoaderException
     */
    public function __construct()
    {
        $this->requiredModules();
    }

    /**
     * @inheritDoc
     */
    protected function listModules(): array
    {
        return ['iblock'];
    }

    /**
     * @return SectionRepository
     * @throws \Bitrix\Main\ObjectNotFoundException
     */
    public function createSectionRepository(): SectionRepository
    {
        return ServiceLocator::getInstance()->get('Example.api.common.repository.section');
    }

    /**
     * @return MenuService
     * @throws \Bitrix\Main\LoaderException
     */
    public function createMenuService(): MenuService
    {
        static $instance = null;

        return $instance ?? ($instance = new MenuService($this));
    }

    /**
     * @param array $section
     *
     * @return TopSection
     */
    public function createTopSectionFromArray(array $section): TopSection
    {
        return TopSection::createFromArray($section);
    }

    /**
     * @param array $section
     *
     * @return SubSection
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     */
    public function createSubSectionFromArray(array $section): SubSection
    {
        return SubSection::createFromArray($section);
    }

    /**
     * @param array $section
     *
     * @return SubSubSection
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     */
    public function createSubSubSectionFromArray(array $section): SubSubSection
    {
        return SubSubSection::createFromArray($section);
    }
}
