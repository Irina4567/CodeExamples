<?php

declare(strict_types = 1);

namespace Example\Api\Menu\Presentation;

use Example\Api\Menu\Domain\Entity\SubSection;
use JsonSerializable;
use Example\Api\Menu\Domain\Entity\TopSection;

/**
 * Class MenuResponse
 *
 * @package Example\Api\Menu\Presentation
 */
class MenuResponse implements JsonSerializable
{
    /**
     * @var SubSection[]
     */
    private $sections = [];

    /**
     * @param SubSection $section
     *
     * @return $this
     */
    public function addSection(SubSection $section): self
    {
        $this->sections[] = $section;

        return $this;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        $result = [];

        foreach ($this->sections as $section)
        {
            $result[$section->getCode()] = $section;
        }

        return $result;
    }
}
