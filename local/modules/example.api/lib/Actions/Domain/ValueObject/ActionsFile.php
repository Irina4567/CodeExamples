<?php

declare(strict_types = 1);

namespace Example\Api\Actions\Domain\ValueObject;

/**
 * Class ActionsLink
 *
 * @package \Example\Api\Actions\Domain\ValueObject
 */
class ActionsFile implements \JsonSerializable
{
    /**
     * @var string
     */
    private $file = '';

    /**
     * ActionsFile constructor.
     *
     * @param $file
     */
    public function __construct($file)
    {
        if ($file)
        {
            $this->link = $link->getValue();
        }
    }

    /**
     * @return array
     */
    public function jsonSerialize(): string
    {
        return $this->link;
    }
}