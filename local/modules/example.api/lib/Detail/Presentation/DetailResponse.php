<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Presentation;

use JsonSerializable;
use Example\Api\Common\Domain\ValueObject\Head;
use Example\Api\Detail\Domain\Entity\Product;

/**
 * Class DetailResponse
 *
 * @package Example\Api\Detail\Presentation
 */
class DetailResponse implements JsonSerializable
{
    /**
     * @var Product
     */
    private $product;

    /**
     * @var Head|null
     */
    private $head;

    /**
     * @var array
     */
    private $breadcrumbs = [];

    /**
     * DetailResponse constructor.
     *
     * @param Product $product
     */
    public function __construct(Product $product)
    {
        $this->product = $product;
    }

    /**
     * @param Head $head
     *
     * @return $this
     */
    public function setHead(Head $head): self
    {
        $this->head = $head;

        return $this;
    }

    /**
     * @param array $breadcrumb
     *
     * @return $this
     */
    public function setBreadcrumbs(array $breadcrumb): self
    {
        $this->breadcrumbs = $breadcrumb;

        return $this;
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        $result = [];

        if ($this->head)
        {
            $result['head'] = $this->head;
        }

        if ($this->breadcrumbs)
        {
            $result['breadcrumbs'] = $this->breadcrumbs;
        }

        $result['product'] = $this->product;

        return $result;
    }
}