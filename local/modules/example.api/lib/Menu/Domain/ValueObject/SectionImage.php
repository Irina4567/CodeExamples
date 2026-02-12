<?php

declare(strict_types = 1);

namespace Example\Api\Menu\Domain\ValueObject;

use Example\Api\Common\Domain\ValueObject\Image;
use Example\Api\Configuration;

/**
 * Class SectionImage
 *
 * @package Example\Api\Menu\Domain\ValueObject
 */
class SectionImage extends Image
{
    /**
     * @var string
     */
    private $url;

    /**
     * @var string
     */
    private $title;

    /**
     * SectionImage constructor.
     *
     * @param int $imageId
     */
    public function __construct(int $imageId, string $title, string $url)
    {
        parent::__construct($imageId, Configuration::widthImageSectionApp(), Configuration::heightImageSectionApp());

        $this->title = $title;
        $this->url = $url;
    }

    public function jsonSerialize(): array
    {
        $result = parent::jsonSerialize();

        $result['title'] = $this->title;
        $result['url'] = $this->url;

        return $result;
    }
}
