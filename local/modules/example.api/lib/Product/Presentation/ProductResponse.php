<?php

declare(strict_types = 1);

namespace Example\Api\Product\Presentation;

use JsonSerializable;
use Example\Api\Product\Domain\Entity\Product;

class ProductResponse implements JsonSerializable
{
    /**
     * @var array
     */
    private $products = [];

    /**
     * @param Product $product
     *
     * @return $this
     */
    final public function addProduct(Product $product): self
    {
        $this->products[] = $product;

        return $this;
    }

    /**
     * @return array
     */
    final public function jsonSerialize(): array
    {
        return empty($this->products) ? [] : ['products' => $this->products];
    }
}