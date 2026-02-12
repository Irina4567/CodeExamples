<?php

declare(strict_types = 1);

namespace Example\Api\Actions\Domain\ValueObject;

use Example\Api\Common\Domain\ValueObject\Image;

/**
 * Class ActionsPreviewImage
 *
 * @package \Example\Api\Actions\Domain\ValueObject
 */
class ActionsPreviewImage extends Image
{
    /**
     * @var int
     */
    private $imageId;

    /**
     * @var int
     */
    private const WIDTH = 910;

    /**
     * @var int
     */
    private const HEIGHT = 536;

    /**
     * DetailImage constructor.
     *
     * @param int $imageId
     */
    public function __construct(int $imageId)
    {
        $this->imageId = $imageId;

        parent::__construct($imageId, self::WIDTH, self::HEIGHT);
    }

    /**
     * @return int
     */
    public function getImageId(): int
    {
        return $this->imageId;
    }
}