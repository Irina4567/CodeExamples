<?php

declare(strict_types = 1);

namespace Example\Api\Menu\Domain\Entity;

use JsonSerializable;

/**
 * Class TopSection
 *
 * @package Example\Api\Menu\Domain\Entity
 */
class TopSection implements JsonSerializable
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
     * @var string
     */
    private $code;

    /**
     * @var string
     */
    private $url;

    /**
     * @var SubSection[]
     */
    private $subSections = [];

    /**
     * @param int    $id
     * @param string $title
     * @param string $code
     * @param string $url
     */
    public function __construct(int $id, string $title, string $code, string $url)
    {
        $this->id = $id;
        $this->title = $title;
        $this->code = $code;
        $this->url = $url;
    }

    /**
     * @param array $section
     *
     * @return self
     */
    public static function createFromArray(array $section): self
    {
        $entity = new self(
            (int)$section['ID'],
            (string)$section['NAME'],
            (string)$section['CODE'],
            '/' . $section['CODE'] . '/'
        );

        if (!empty($section['PICTURE']))
        {
            //$entity->setImage(new SectionImage((int)$section['PICTURE']));
        }

        return $entity;
    }

    /**
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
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
     * @return array
     */
    public function jsonSerialize(): array
    {
        $result = [
            'id'    => $this->id,
            'title' => $this->title,
            'url'   => $this->url,
        ];

        if ($this->subSections)
        {
            $result['items'] = $this->subSections;
        }

        return $result;
    }
}
