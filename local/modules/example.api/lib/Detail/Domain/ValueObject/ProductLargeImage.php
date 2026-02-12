<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\ValueObject;

use Example\Api\Common\Domain\ValueObject\Image;
use Example\Api\Configuration;

/**
 * Class ProductLargeImage
 *
 * @package Example\Api\Detail\Domain\ValueObject
 */
class ProductLargeImage extends Image
{
    /**
     * ProductImage constructor.
     *
     * @param int $imageId
     */
    public function __construct(int $imageId)
    {
        parent::__construct($imageId, Configuration::widthImageLargeProductApp(), Configuration::heightImageLargeProductApp());
    }
}