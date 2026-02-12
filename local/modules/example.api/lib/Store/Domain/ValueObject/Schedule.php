<?php

declare(strict_types=1);

namespace Example\Api\Store\Domain\ValueObject;

use JsonSerializable;

/**
 * Class Schedule
 *
 * @package Example\Api\Store\Domain\ValueObject
 */
class Schedule implements JsonSerializable
{
    /**
     * @var string
     */
    private $value;

    /**
     * @param string $value
     */
    public function __construct(string $value)
    {
        $this->value = $value;
    }

    /**
     * @return string
     */
    public function jsonSerialize(): string
    {
        return str_replace(['#mon#', '#sun#'], ['Пн', 'Вс'], $this->value);
    }
}
