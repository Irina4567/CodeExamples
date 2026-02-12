<?php

declare(strict_types = 1);

namespace Example\Api\Store\Domain\Entity;

use Example\Api\Store\Domain\ValueObject\Phone;
use Example\Api\Store\Domain\ValueObject\Schedule;
use Example\Api\Common\Domain\ValueObject\Image;
use Example\Api\Store\Domain\ValueObject\Coordinates;
use Example\Base\Helpers\Formatter;

/**
 * Class Store
 *
 * @package Example\Api\Store\Domain\Entity
 */
class Store implements \JsonSerializable
{
    const WITH_IMAGE = 1000;

    const HEIGHT_IMAGE = 1000;
    /**
     * @var int
     */
    protected $id;

    /**
     * @var string
     */
    protected $guid;

    /**
     * @var string
     */
    protected $title;

    /**
     * @var string
     */
    protected $description;

    /**
     * @var string
     */
    protected $address;

    /**
     * @var Coordinates
     */
    protected $coords;

    /**
     * @var string
     */
    protected $city;

    /**
     * @var Phone
     */
    protected $phone;

    /**
     * @var Schedule
     */
    protected $schedule;

    /**
     * @var string
     */
    protected $email;

    /**
     * @var Image
     */
    protected $image;

    /**
     * @param int $id
     * @param string $guid
     * @param string $title
     * @param string $description
     * @param string $address
     * @param Coordinates $coords
     * @param string $city
     * @param Phone $phone
     * @param Schedule $schedule
     * @param string $email
     */
    protected function __construct(
        int $id,
        string $guid,
        string $title,
        string $description,
        string $address,
        Coordinates $coords,
        string $city,
        Phone $phone,
        Schedule $schedule,
        string $email = ''
    )
    {
        $this->id = $id;
        $this->guid = $guid;
        $this->title = $title;
        $this->description = $description;
        $this->address = $address;
        $this->coords = $coords;
        $this->city = $city;
        $this->phone = $phone;
        $this->schedule = $schedule;
        $this->email = $email;
    }

    /**
     * @param array $store
     *
     * @return static
     */
    public static function createFromArray(array $store): self
    {
        $item = new self(
            (int) $store['ID'],
            $store['XML_ID'] ?? '',
            $store['TITLE'] ?? '',
            $store['DESCRIPTION'] ?? '',
            $store['ADDRESS'] ?? '',
            new Coordinates((float) $store['GPS_N'] ?? 0, (float) $store['GPS_S'] ?? 0),
            (string)$store['UF_CITY'] ?? '',
            new Phone($store['PHONE'] ?? ''),
            new Schedule($store['SCHEDULE'] ?? ''),
            $store['EMAIL'] ?? ''
        );

        if ($store['IMAGE_ID'])
        {
            $item->setImage(new Image((int)$store['IMAGE_ID'], self::WITH_IMAGE, self::HEIGHT_IMAGE));
        }

        return $item;
    }

    /**
     * @param Image $image
     * @return void
     */
    private function setImage(Image $image)
    {
        $this->image = $image;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        $data = [
            'id' => $this->id,
            'guid' => Formatter::formatString($this->guid),
            'title' => Formatter::formatString($this->title),
            'description' => Formatter::formatString($this->description),
            'address' => Formatter::formatString($this->address),
            'coords' => Formatter::formatObject($this->coords),
            'city' => Formatter::formatString($this->city),
            'phone' => Formatter::formatObject($this->phone),
            'email' => Formatter::formatString($this->email),
            'schedule' => Formatter::formatObject($this->schedule),
            'image' => Formatter::formatObject($this->image),
        ];

        return $data;
    }
}
