<?php

declare(strict_types=1);

namespace Example\Api\Menu\Domain\Service;

use Bitrix\Main\ArgumentException;
use Bitrix\Main\ORM\Objectify\Collection;
use Example\Api\Common\Domain\Specification\Section\ActiveSpecification;
use Example\Base\Component\Modules;
use Example\Api\Menu\Application\Factory\MenuFactory;
use Example\Api\Menu\Presentation\MenuResponse;

/**
 * Class MenuService
 *
 * @package Example\Api\Menu\Domain\Service
 */
class MenuService
{
    use Modules;

    /**
     * @var MenuFactory
     */
    private $factory;

    /**
     * MenuService constructor.
     *
     * @param MenuFactory $factory
     *
     * @throws \Bitrix\Main\LoaderException
     */
    public function __construct(MenuFactory $factory)
    {
        $this->requiredModules();

        $this->factory = $factory;
    }

    /**
     * @inheritDoc
     */
    protected function listModules(): array
    {
        return ['iblock'];
    }

    /**
     * @return MenuResponse
     * @throws ArgumentException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\ObjectNotFoundException
     * @throws \Bitrix\Main\ObjectPropertyException
     * @throws \Bitrix\Main\SystemException
     * @throws \Throwable
     */
    public function get(): MenuResponse
    {
        $sectionRepository = $this->factory->createSectionRepository();
        $sections = $sectionRepository->getAll(null, new ActiveSpecification());

        $sectionsTree = [];

        if ($sections)
        {
            $sectionsTree = $this->aggregateSectionAttrs(
                $sectionRepository->filterTreeByIds(
                    $sectionRepository->buildSectionTree($sections),
                    array_keys($sections)
                )
            );
        }

        return $this->createMenuResponse($sectionsTree);
    }

    /**
     * @param array $sections
     *
     * @return array
     */
    private function aggregateSectionAttrs(array $sections): array
    {
        foreach ($sections as &$section)
        {
            if (!empty($section['ITEMS']) && is_array($section['ITEMS']))
            {
                $section['ITEMS'] = $this->aggregateSectionAttrs($section['ITEMS']);
            }
        }

        return $sections;
    }

    /**
     * @param array $sectionsTree
     *
     * @return MenuResponse
     * @throws ArgumentException
     * @throws \Bitrix\Main\LoaderException
     * @throws \Bitrix\Main\SystemException
     */
    private function createMenuResponse(
        array      $sectionsTree
    ): MenuResponse
    {
        $menu = new MenuResponse();

        foreach ($sectionsTree as $section)
        {
            $level1 = $this
                ->factory
                ->createSubSectionFromArray($section);

            foreach ((array)$section['ITEMS'] as $subSection)
            {
                $level2 = $this
                    ->factory
                    ->createSubSectionFromArray($subSection);

                if ($level2->isDropdown())
                {
                    foreach ((array)$subSection['ITEMS'] as $subSubSection)
                    {
                        $level3 = $this->factory->createSubSubSectionFromArray($subSubSection);

                        foreach ((array)$subSubSection['ITEMS'] as $subSubSubSection)
                        {
                            $level3->addSubSection($this->factory->createSubSubSectionFromArray($subSubSubSection));
                        }

                        $level2->addSubSubSection($level3);
                    }
                }

                $level1->addSubSection($level2);
            }

            $menu->addSection($level1);
        }

        return $menu;
    }

    /**
     * @param array $ids
     * @param Collection $collection
     *
     * @return array
     * @throws \Bitrix\Main\SystemException
     */
    private function filterReferencesByIds(array $ids, Collection $collection): array
    {
        $entities = [];

        foreach ($collection as $entity)
        {
            if (in_array($entity->getId(), $ids, false))
            {
                $entities[] = $entity;
            }
        }

        return $entities;
    }

    /**
     * @param string $sectionCode
     * @param Collection $collection
     *
     * @return array
     * @throws \Bitrix\Main\SystemException
     */
    private function filterReferencesBySectionCode(string $sectionCode, Collection $collection): array
    {
        $entities = [];

        foreach ($collection as $entity)
        {
            if ($entity->getIblockSection()->getCode() === $sectionCode)
            {
                $entities[] = $entity;
            }
        }

        return $entities;
    }
}
