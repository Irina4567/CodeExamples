<?php

declare(strict_types=1);

namespace Example\Api\Actions\Domain\ValueObject;

use Bitrix\Iblock\Elements\EO_ElementActions;
use Bitrix\Main\Type\DateTime;
use Example\Api\Common\Domain\ValueObject\Date;
use Example\Api\Common\Domain\ValueObject\DetailUrl;
use Example\Base\Helpers\Formatter;

/**
 * Class ActionsListItem
 *
 * @package \Example\Api\Actions\Domain\ValueObject
 */
class ActionsListItem implements \JsonSerializable
{
    /**
     * @var int
     */
    private $id;

    /**
     * @var string
     */
    private $code;

    /**
     * @var string
     */
    private $title;

    /**
     * @var string
     */
    private $description;

    /**
     * @var ActionsPreviewImage
     */
    private $image;

    /**
     * @var Date
     */
    private $date;

    /**
     * @var DetailUrl
     */
    private $url;

    /**
     * ActionsListItem constructor
     *
     * @param int          $id
     * @param string       $title
     * @param string       $description
     * @param ActionsPreviewImage $image
     * @param Date         $date
     * @param DetailUrl    $url
     */
    private function __construct(
        int $id,
        string $code,
        string $title,
        string $description,
        ActionsPreviewImage $image,
        Date $date,
        DetailUrl $url,
    )
    {
        $this->id = $id;
        $this->code = $code;
        $this->title = $title;
        $this->description = $description;
        $this->image = $image;
        $this->date = $date;
        $this->url = $url;
    }

    /**
     * @param EO_ElementActions $item
     *
     * @return ActionsListItem
     */
    public static function createFromORMEntity(EO_ElementActions $item): self
    {
        return new self(
            $item->getId(),
            $item->getCode(),
            $item->getName(),
            strip_tags($item->getPreviewText()),
            new ActionsPreviewImage($item->getPreviewPicture()),
            new Date($item->getActiveFrom(), $item->getActiveTo()),
            new DetailUrl(
                $item->getIblock()->getDetailPageUrl(),
                ['CODE' => $item->getCode()]
            ),
        );

    }

    /**
     * @return array
     */
    public function jsonSerialize(): array
    {
        return [
            'id' => $this->id,
            'code' => Formatter::formatString($this->code),
            'title' => Formatter::formatString($this->title),
            'description' => Formatter::formatString($this->description),
            'image' => Formatter::formatObject($this->image),
            'date' => Formatter::formatObject($this->date),
            'url' => Formatter::formatObject($this->url),
        ];
    }
}