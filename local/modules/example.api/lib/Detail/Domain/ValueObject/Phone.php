<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\ValueObject;

use Bitrix\Main\PhoneNumber\Format;
use Bitrix\Main\PhoneNumber\Parser;
use Bitrix\Main\PhoneNumber\PhoneNumber;
use JsonSerializable;
use Example\Api\Detail\Domain\Exception\InvalidPhoneException;

/**
 * Class Phone
 *
 * @package Example\Api\Detail\Domain\ValueObject
 */
class Phone implements JsonSerializable
{
    /**
     * @var PhoneNumber
     */
    private $phone;

    /**
     * @param string $phone
     *
     * @throws InvalidPhoneException
     */
    public function __construct(string $phone)
    {
        $this->phone = Parser::getInstance()->parse(trim($phone));

        if (!$this->phone->isValid())
        {
            throw new InvalidPhoneException('Invalid phone format');
        }
    }

    /**
     * @return array
     */
    final public function jsonSerialize(): array
    {
        return [
            'raw'       => $this->phone->format(Format::E164),
            'formatted' => $this->phone->format(),
        ];
    }
}