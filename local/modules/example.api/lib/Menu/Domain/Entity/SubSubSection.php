<?php

declare(strict_types = 1);

namespace Example\Api\Menu\Domain\Entity;

use JsonSerializable;
use Example\Api\Common\Domain\ValueObject\CatalogUrl;
use Example\Api\Menu\Domain\ValueObject\SectionSmallImage;

/**
 * Class SubSubSection
 *
 * @package Example\Api\Menu\Domain\Entity
 */
class SubSubSection implements JsonSerializable
{
    /**
     * @var int
     */
    private $id;

    /**
     * @var string
     */
    private $title;

    /**
     * @var CatalogUrl
     */
    private $url;

    /**
     * @var bool
     */
    private $marker = false;

    /**
     * @var bool
     */
    private $highlight = false;

    /**
     * @var SectionSmallImage
     */
    private $image;

    /**
     * @var SubSubSection[]
     */
    private $subSections = [];

    /**
     * @param int        $id
     * @param string     $title
     * @param CatalogUrl $url
     * @param bool       $marker
     * @param bool       $highlight
     */
    public function __construct(int $id, string $title, CatalogUrl $url, bool $marker = false, bool $highlight = false)
    {
        $this->id = $id;
        $this->title = $title;
        $this->url = $url;
        $this->marker = $marker;
        $this->highlight = $highlight;
    }

    /**
     * @param array $section
     *
     * @return static
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     */
    public static function createFromArray(array $section): self
    {
        $entity = new self(
            (int)$section['ID'],
            (string)$section['NAME'],
            CatalogUrl::createSectionUrlFromVariables($section),
            (int)$section['UF_MARKER'] === 1,
            (int)$section['UF_HIGHLIGHT'] === 1
        );

        if (!empty($section['PICTURE']))
        {
            $entity->setImage(new SectionSmallImage((int)$section['PICTURE']));
        }

        return $entity;
    }

    /**
     * @param SubSubSection $section
     *
     * @return $this
     */
    public function addSubSection(SubSubSection $section): self
    {
        $this->subSections[] = $section;

        return $this;
    }

    /**
     * @param SectionSmallImage $image
     *
     * @return $this
     */
    public function setImage(SectionSmallImage $image): self
    {
        $this->image = $image;

        return $this;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        $result = [
            'id'        => $this->id,
            'title'     => $this->title,
            'marker'    => $this->marker,
            'highlight' => $this->highlight,
            'url'       => $this->url,
        ];

        if ($this->subSections)
        {
            $result['items'] = $this->subSections;
        }

        if ($this->image)
        {
            $result['image'] = $this->image;
        }

        return $result;
    }
}
