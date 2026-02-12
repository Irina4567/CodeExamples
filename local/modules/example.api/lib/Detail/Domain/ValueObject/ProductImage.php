<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\ValueObject;

use Example\Api\Common\Domain\ValueObject\Image;
use Example\Api\Configuration;

/**
 * Class ProductImage
 *
 * @package Example\Api\Detail\Domain\ValueObject
 */
class ProductImage extends Image
{
    /**
     * ProductImage constructor.
     *
     * @param int $imageId
     */
    public function __construct(int $imageId)
    {
        parent::__construct($imageId, Configuration::widthImageProductApp(), Configuration::heightImageProductApp());
    }
}