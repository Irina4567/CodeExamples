<?php

declare(strict_types = 1);

namespace Example\Api\Menu\Domain\Entity;

use JsonSerializable;
use Example\Api\Common\Domain\ValueObject\CatalogUrl;

/**
 * Class Reference
 *
 * @package Example\Api\Menu\Domain\Entity
 */
class Reference implements JsonSerializable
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
     * @param int        $id
     * @param string     $title
     * @param CatalogUrl $url
     */
    public function __construct(int $id, string $title, CatalogUrl $url)
    {
        $this->id = $id;
        $this->title = $title;
        $this->url = $url;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'id'    => $this->id,
            'title' => $this->title,
            'url'   => $this->url,
        ];
    }
}
