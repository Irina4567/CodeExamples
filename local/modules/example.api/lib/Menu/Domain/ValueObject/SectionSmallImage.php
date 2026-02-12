<?php

declare(strict_types = 1);

namespace Example\Api\Menu\Domain\ValueObject;

use Example\Api\Common\Domain\ValueObject\Image;
use Example\Api\Configuration;

/**
 * Class SectionSmallImage
 *
 * @package Example\Api\Menu\Domain\ValueObject
 */
class SectionSmallImage extends Image
{
    /**
     * SectionImage constructor.
     *
     * @param int $imageId
     */
    public function __construct(int $imageId)
    {
        parent::__construct($imageId, Configuration::widthImageSmallSectionApp(), Configuration::heightImageSmallSectionApp());
    }

    public function jsonSerialize(): array
    {
        $result = parent::jsonSerialize();

        return (array) $result;
    }
}
