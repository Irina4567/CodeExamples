<?php

declare(strict_types = 1);

namespace Example\Api\Detail\Domain\ValueObject;

use Bitrix\Main\Web\Uri;
use CFile;
use Example\Base\Configuration;

/**
 * Class ProductVideo
 *
 * @package Example\Api\Detail\Domain\ValueObject
 */
class ProductVideo implements \JsonSerializable
{
    /**
     * @var Uri
     */
    private Uri $uri;


    /**
     * @param int $videoId
     * @throws \Bitrix\Main\ArgumentNullException
     * @throws \Bitrix\Main\ArgumentOutOfRangeException
     */
    public function __construct(int $videoId)
    {
        $videoPath = CFile::GetPath($videoId);

        if (empty(parse_url($videoPath, PHP_URL_SCHEME)))
        {
            $src = 'https://' .Configuration::getServerName() . $videoPath;
        }
        else
        {
            $src = $videoPath;
        }

        $this->uri = new Uri($src);
    }


    /**
     * @return mixed|string
     */
    public function jsonSerialize()
    {
        return $this->uri->jsonSerialize();
    }
}