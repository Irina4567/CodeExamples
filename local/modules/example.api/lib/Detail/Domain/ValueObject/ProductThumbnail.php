<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\ValueObject;

use Example\Api\Common\Domain\ValueObject\Image;
use Example\Api\Configuration;

/**
 * Class ProductThumbnail
 *
 * @package Example\Api\Detail\Domain\ValueObject
 */
class ProductThumbnail extends Image
{
    /**
     * ProductImage constructor.
     *
     * @param int $imageId
     */
    public function __construct(int $imageId)
    {
        parent::__construct($imageId, Configuration::widthImageThumbnailProductApp(), Configuration::heightImageThumbnailProductApp());
    }
}