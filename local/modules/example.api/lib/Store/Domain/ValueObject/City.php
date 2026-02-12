<?php

declare(strict_types=1);

namespace Example\Api\Store\Domain\ValueObject;

use JsonSerializable;

/**
 * Class City
 *
 * @package Example\Api\Store\Domain\ValueObject
 */
class City implements JsonSerializable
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
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'title' => $this->value,
            'code' => $this->getCode(),
        ];
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->value;
    }

    /**
     * @return string
     */
    public function getCode(): string
    {
        return translit($this->value);
    }
}
