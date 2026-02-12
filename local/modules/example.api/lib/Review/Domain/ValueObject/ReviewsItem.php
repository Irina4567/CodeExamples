<?php

declare(strict_types=1);

namespace Example\Api\Review\Domain\ValueObject;

use Example\Api\Configuration;
use Example\Api\Common\Domain\ValueObject\Date;
use Example\Base\Helpers\Formatter;

/**
 * Class ReviewsItem
 *
 * @package \Example\Api\Actions\Domain\ValueObject
 */
class ReviewsItem implements \JsonSerializable
{
    /**
     * @var int
     */
    private $id;

    /**
     * @var string
     */
    private $description;

    /**
     * @var Date
     */
    private $date;

    /**
     * @var int
     */
    private $rate;

    /**
     * @var string
     */
    private $status;

    /**
     * @var string
     */
    private $statusId;

    /**
     * @var string
     */
    private $userName;


    /**
     * @var int
     */
    private $productId;

    /**
     * @var string
     */
    private $productTitle;

    /**
     * @var array
     */
    private $productImages;

    /**
     * @var string
     */
    private $productPrice;

    /**
     * ActionsListItem constructor
     *
     * @param int $id
     * @param string  $description
     * @param int $rate
     * @param string $date
     * @param string $status
     * @param int $productId
     * @param string $productTitle
     * @param array $productImages
     * @param string $productPrice
     * @param string $userName
     */
    private function __construct(
        int $id,
        string $description,
        int $rate,
        string $date,
        string $status,
        string $statusId,
        int $productId,
        string $productTitle,
        array $productImages,
        string $productPrice,
        ?string $userName,
    )
    {
        $this->id = $id;
        $this->description = $description;
        $this->date = $date;
        $this->rate = $rate;
        $this->status = $status;
        $this->statusId = $statusId;
        $this->productId = $productId;
        $this->productTitle = $productTitle;
        $this->productImages = $productImages;
        $this->productPrice = $productPrice;
        $this->userName = $userName;
    }

    /**
     * @param array $item
     *
     * @return array
     */
    public static function createFromORMEntity(array $item): self
    {
        return new self(
            $item['id'],
            $item['description'],
            $item['rate'],
            $item['date'],
            $item['status'],
            $item['statusId'],
            $item['productId'],
            $item['productTitle'],
            $item['productImages'],
            $item['productPrice'],
            $item['userName'] ?? null,
        );
    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'description' => Formatter::formatString($this->description),
            'rate' => $this->rate,
            'date' => $this->date,
            'status' => new Status($this->status, isset(Configuration::getColorListByStatusIdReview()[$this->statusId]) ? Configuration::getColorListByStatusIdReview()[$this->statusId]: null,),
            'productId' => $this->productId,
            'productTitle' =>  Formatter::formatString($this->productTitle),
            'productImages' => $this->productImages,
            'productPriceFormatted' => Formatter::formatString($this->productPrice),
            'userName' => Formatter::formatString($this->userName),
        ];
    }
}