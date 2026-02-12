<?php

declare(strict_types=1);

namespace Example\Api\Actions\Domain\ValueObject;

use Bitrix\Iblock\Elements\EO_ElementActions;
use Bitrix\Main\Type\DateTime;
use Example\Api\Common\Domain\ValueObject\Date;
use Example\Base\Helpers\Formatter;

/**
 * Class ActionsItem
 *
 * @package \Example\Api\Actions\Domain\ValueObject
 */
class ActionsItem implements \JsonSerializable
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
     * @var ActionsTextFormatted
     */
    private $descriptionFormatted;

    /**
     * @var ActionsDetailImage
     */
    private $image;

    /**
     * @var Date
     */
    private $date;

    /**
     * @var string
     */
    private $file;

    /**
     * ActionsListItem constructor
     *
     * @param int          $id
     * @param string       $code
     * @param string       $title
     * @param string       $description
     * @param ActionsTextFormatted       $descriptionFormatted
     * @param ActionsDetailImage $image
     * @param Date         $file
     */
    private function __construct(
        int $id,
        string $code,
        string $title,
        string $description,
        ActionsTextFormatted $descriptionFormatted,
        ActionsDetailImage $image,
        Date $date,
        ?string $file,
    )
    {
        $this->id = $id;
        $this->code = $code;
        $this->title = $title;
        $this->description = $description;
        $this->descriptionFormatted = $descriptionFormatted;
        $this->image = $image;
        $this->date = $date;
        $this->file = $file;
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
            strip_tags($item->getDetailText()),
            new ActionsTextFormatted($item->getDetailText() ?? null),
            new ActionsDetailImage($item->getPreviewPicture()),
            new Date($item->getActiveFrom(), $item->getActiveTo()),
            ($item->getFile() && $item->getFile()->getValue()) ? \CFile::GetPath($item->getFile()->getValue()) : null,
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
            'descriptionFormatted' => Formatter::formatString($this->descriptionFormatted->jsonSerialize()),
            'image' => Formatter::formatObject($this->image),
            'date' => Formatter::formatObject($this->date),
            'file' => Formatter::formatString($this->file),
        ];
    }
}