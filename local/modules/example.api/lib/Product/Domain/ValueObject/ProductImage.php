<?php

declare(strict_types = 1);

namespace Example\Api\Product\Domain\ValueObject;

use Example\Api\Common\Domain\ValueObject\Image;

class ProductImage extends Image
{
    /**
     * @var int
     */
    private const WIDTH = 268;

    /**
     * @var int
     */
    private const HEIGHT = 384;

    /**
     * ProductImage constructor.
     *
     * @param int $imageId
     */
    public function __construct(int $imageId)
    {
        parent::__construct($imageId, self::WIDTH, self::HEIGHT);
    }
}