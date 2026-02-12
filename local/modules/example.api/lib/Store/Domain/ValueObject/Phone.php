<?php

declare(strict_types=1);

namespace Example\Api\Store\Domain\ValueObject;

use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\PhoneNumber\Parser;
use JsonSerializable;

/**
 * Class Phone
 *
 * @package Example\Api\Store\Domain\ValueObject
 */
class Phone implements JsonSerializable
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
        $parser = Parser::getInstance();

        $phoneNumber = $parser->parse(trim($this->value));

        if ($phoneNumber->isValid())
        {
            return [
                'raw' => $phoneNumber->format(Format::E164),
                'formatted' => $phoneNumber->format(),
            ];
        }

        return [];
    }
}
