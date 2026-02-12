<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\ValueObject;

use JsonSerializable;
use Example\Api\Detail\Domain\Entity\Store;

/**
 * Class Stock
 *
 * @package Example\Api\Detail\Domain\ValueObject
 */
class Stock implements JsonSerializable
{
    /**
     * @var Store
     */
    private $store;

    /**
     * @var int
     */
    private $quantity = 0;

    /**
     * @param Store $store
     * @param int   $quantity
     */
    public function __construct(Store $store, int $quantity = 0)
    {
        $this->store = $store;
        $this->quantity = $quantity;
    }

    /**
     * @return Store
     */
    final public function getStore(): Store
    {
        return $this->store;
    }

    /**
     * @return array
     */
    final public function jsonSerialize(): array
    {
        return [
            'store'    => $this->getStore(),
            'quantity' => $this->quantity,
        ];
    }
}