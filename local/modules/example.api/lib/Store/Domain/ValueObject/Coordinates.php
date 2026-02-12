<?php

declare(strict_types=1);

namespace Example\Api\Store\Domain\ValueObject;

use JsonSerializable;

/**
 * Class Coordinates
 *
 * @package Example\Api\Store\Domain\ValueObject
 */
class Coordinates implements JsonSerializable
{
    /**
     * @var ?float
     */
    private ?float $lat;

    /**
     * @var ?float
     */
    private ?float $lon;

    /**
     * @param string $value
     */
    public function __construct(float $lat = 0, float $lon = 0)
    {
        $this->lat = $lat;
        $this->lon = $lon;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        $data = [];
        if ($this->lat)
        {
            $data['latitude'] = $this->lat;
        }

        if ($this->lon)
        {
            $data['longitude'] = $this->lon;
        }

        return $data;
    }
}
