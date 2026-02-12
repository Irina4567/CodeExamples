<?php

declare(strict_types = 1);

namespace Example\Api\Actions\Domain\ValueObject;

/**
 * Class ActionsTextFormatted
 *
 * @package \Example\Api\Actions\Domain\ValueObject
 */
class ActionsTextFormatted implements \JsonSerializable
{
    /**
     * @var string
     */
    private $textFormatted;

    /**
     * ActionsLink constructor.
     *
     * @param $link
     */
    public function __construct($text = null)
    {
        if (!empty($text))
        {
            $text = strip_tags($text);
            $text = preg_replace('/\n\n+/', "\n", $text);
            $text = preg_replace('/\s\s+/', "\n\n", $text);
            $text = str_replace('&nbsp;', ' ', $text);

            $this->textFormatted = trim($text);
        }
    }

    /**
     * @return array
     */
    public function jsonSerialize(): ?string
    {
        return $this->textFormatted;
    }
}