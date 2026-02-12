<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Presentation;

use JsonSerializable;

/**
 * Class AmountPurchasesResponse
 *
 * @package Example\Api\Detail\Presentation
 */
class AmountPurchasesResponse implements JsonSerializable
{

    /**
     * @var int
     */
    private $amountPurchases;

    /**
     * @param int $amountPurchases
     *
     * @return $this
     */
    public function setAmountPurchaseProduct(array $amountPurchase): self
    {
        $this->amountPurchases = $amountPurchase;

        return $this;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        $result = [];

        if ($this->amountPurchases)
        {
            $result['amountPurchases'] = $this->amountPurchases;
        }

        return $result;
    }
}