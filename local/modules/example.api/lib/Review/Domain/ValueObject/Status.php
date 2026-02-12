<?php

declare(strict_types=1);

namespace Example\Api\Review\Domain\ValueObject;

use JsonSerializable;

/**
 * Class Status
 *
 * @package Example\Api\Review\Domain\ValueObject
 */
class Status implements JsonSerializable
{
    /**
     * @var string
     */
    private string $textStatus;

    /**
     * @var string
     */
    private ?string $colorStatus;

    /**
     * @param string $value
     */
    public function __construct(string $textStatus, ?string $colorStatus)
    {
        $this->textStatus = $textStatus;
        $this->colorStatus = $colorStatus;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        $data = [];

        if ($this->textStatus)
        {
            $data['text'] = $this->textStatus;
        }

        if ($this->colorStatus)
        {
            $data['color'] = $this->colorStatus;
        }

        return $data;
    }
}
