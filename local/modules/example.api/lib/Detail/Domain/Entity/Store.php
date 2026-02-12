<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\Entity;

use JsonSerializable;
use Example\Api\Common\Domain\ValueObject\Coordinates;
use Example\Api\Detail\Domain\ValueObject\Phone;
use Example\Api\Detail\Domain\ValueObject\Schedule;

/**
 * Class Store
 *
 * @package Example\Api\Detail\Domain\Entity
 */
class Store implements JsonSerializable
{
    /**
     * @var
     */
    private $id;

    /**
     * @var string
     */
    private $title;

    /**
     * @var string
     */
    private $address;

    /**
     * @var string
     */
    private $metro;

    /**
     * @var Coordinates
     */
    private $coordinates;

    /**
     * @var Phone
     */
    private $phone;

    /**
     * @var Schedule
     */
    private $schedule;

    /**
     * @var bool
     */
    private $issuingCenter;

    private string $guid;

    /**
     * @param int    $id
     * @param string $title
     */
    public function __construct(int $id, string $title)
    {
        $this->id = $id;
        $this->title = $title;
    }

    /**
     * @return int
     */
    final public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    final public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @param string $address
     *
     * @return $this
     */
    final public function setAddress(string $address): self
    {
        $this->address = $address;

        return $this;
    }

    /**
     * @param string $metro
     *
     * @return $this
     */
    final public function setMetro(string $metro): self
    {
        $this->metro = $metro;

        return $this;
    }

    /**
     * @param Coordinates $coordinates
     *
     * @return $this
     */
    final public function setCoordinates(Coordinates $coordinates): self
    {
        $this->coordinates = $coordinates;

        return $this;
    }

    /**
     * @param Phone $phone
     *
     * @return $this
     */
    final public function setPhone(Phone $phone): self
    {
        $this->phone = $phone;

        return $this;
    }

    /**
     * @param Schedule $schedule
     *
     * @return $this
     */
    final public function setSchedule(Schedule $schedule): self
    {
        $this->schedule = $schedule;

        return $this;
    }

    /**
     * @param bool $issuingCenter
     *
     * @return $this
     */
    final public function setIssuingCenter(bool $issuingCenter): self
    {
        $this->issuingCenter = $issuingCenter;

        return $this;
    }

    public function setGuid(string $guid): self
    {
        $this->guid = $guid;

        return $this;
    }

    /**
     * @return array
     */
    final public function jsonSerialize(): array
    {
        $result = [
            'id'    => $this->getId(),
            'title' => $this->getTitle(),
        ];

        if (!empty($this->address))
        {
            $result['address'] = $this->address;
        }

        if (!empty($this->metro))
        {
            $result['metro'] = $this->metro;
        }

        if (!empty($this->coordinates))
        {
            $result = array_merge($result, $this->coordinates->jsonSerialize());
        }

        if (!empty($this->phone))
        {
            $result['phone'] = $this->phone->jsonSerialize();
        }

        if (!empty($this->schedule))
        {
            $result['schedule'] = $this->schedule->jsonSerialize();
        }

        if (!empty($this->issuingCenter))
        {
            $result['issuing_center'] = $this->issuingCenter;
        }

        if (!empty($this->guid))
        {
            $result['guid'] = $this->guid;
        }

        return $result;
    }
}