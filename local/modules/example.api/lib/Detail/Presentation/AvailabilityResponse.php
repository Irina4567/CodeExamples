<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Presentation;

use JsonSerializable;
use Example\Api\Configuration;
use Example\Api\Detail\Domain\ValueObject\Stock;

/**
 * Class AvailabilityResponse
 *
 * @package Example\Api\Detail\Presentation
 */
class AvailabilityResponse implements JsonSerializable
{
    /**
     * @var Stock[]
     */
    private $stocks = [];

    /**
     * @param Stock $stock
     *
     * @return $this
     */
    final public function addStock(Stock $stock): self
    {
        $this->stocks[] = $stock;

        return $this;
    }

    /**
     * @return array
     */
    final public function jsonSerialize(): array
    {
        $stocks = $this->stocks;

        usort(
            $stocks,
            static function (Stock $stockA, Stock $stockB): int {
                $onlineStoreId = Configuration::getOnlineStoreId();

                if ($stockA->getStore()->getId() === $onlineStoreId)
                {
                    return -1;
                }

                if ($stockB->getStore()->getId() === $onlineStoreId)
                {
                    return 1;
                }

                return $stockA->getStore()->getTitle() <=> $stockB->getStore()->getTitle();
            }
        );

        return array_map(
            static function (Stock $stock): array {
                return $stock->jsonSerialize();
            },
            $stocks
        );
    }
}