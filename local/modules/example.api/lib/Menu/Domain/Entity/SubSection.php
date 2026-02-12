<?php

declare(strict_types = 1);

namespace Example\Api\Menu\Domain\Entity;

use Example\Api\Menu\Domain\ValueObject\SectionSmallImage;
use Example\Base\Helpers\Formatter;
use JsonSerializable;
use Example\Api\Common\Domain\ValueObject\CatalogUrl;

/**
 * Class SubSection
 *
 * @package Example\Api\Menu\Domain\Entity
 */
class SubSection implements JsonSerializable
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
    private $dropdown = false;

    /**
     * @var bool
     */
    private $highlight = false;

    /**
     * @var bool
     */
    private $ageRestriction = false;

    /**
     * @var SubSection[]
     */
    private $subSections = [];

    /**
     * @var SectionSmallImage
     */
    private $image;

    private $code;

    /**
     * @param int        $id
     * @param string     $title
     * @param CatalogUrl $url
     * @param bool       $dropdown
     * @param bool       $highlight
     */
    public function __construct(
        int $id,
        string $code,
        string $title,
        CatalogUrl $url,
        bool $dropdown = false,
        bool $highlight = false,
        bool $ageRestriction = false
    ) {
        $this->id = $id;
        $this->code = $code;
        $this->title = $title;
        $this->url = $url;
        $this->dropdown = $dropdown;
        $this->highlight = $highlight;
        $this->ageRestriction = $ageRestriction;
    }

    /**
     * @param array $section
     *
     * @return self
     * @throws \Bitrix\Main\ArgumentException
     * @throws \Bitrix\Main\LoaderException
     */
    public static function createFromArray(array $section): self
    {
        $entity = new self(
            (int)$section['ID'],
            (string)$section['CODE'],
            (string)$section['NAME'],
            CatalogUrl::createSectionUrlFromVariables($section),
            (int)$section['UF_DROPDOWN'] === 1,
            (int)$section['UF_HIGHLIGHT'] === 1,
            (int)$section['UF_AGE_RESTRICTION'] === 1
        );

        if (!empty($section['PICTURE']))
        {
            $entity->setImage(new SectionSmallImage((int)$section['PICTURE']));
        }

        return $entity;
    }

    /**ß
     *
     * @return bool
     */
    public function isDropdown(): bool
    {
        return $this->dropdown;
    }


    /**
     * @param SubSection $section
     *
     * @return $this
     */
    public function addSubSection(SubSection $section): self
    {
        $this->subSections[] = $section;

        return $this;
    }

    /**
     * @param SubSubSection $section
     *
     * @return $this
     */
    public function addSubSubSection(SubSubSection $section): self
    {
        $this->subSections[] = $section;

        return $this;
    }


    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        $result = [
            'id'          => $this->id,
            'code'        => $this->code,
            'title'       => $this->title,
            'url'         => $this->url,
            'age_restriction' => $this->ageRestriction,
        ];

        $result['image'] = Formatter::formatObject($this->image);

        if (!empty($this->subSections))
        {
            $result['sections'] = [
                'title' => 'Категории',
                'items' => $this->subSections,
            ];
        }

        return $result;
    }

    /**
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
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
}
