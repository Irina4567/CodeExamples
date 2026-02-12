<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Type\Collection;
use Example\Base\Component\Base;
use Example\Base\Component\Tools;
use Example\Base\Helpers\Image;
use Example\Shop\Component\Catalog\Element;
use Example\Shop\Location;

class ExampleCatalogDetailRelatedComponent extends Base
{
    public function onPrepareComponentParams($params)
    {
        $params['STORES_ID'] = Location::getStoresId();

        Collection::normalizeArrayValuesByInt($params['RELATED']);

        return $params;
    }

    protected function processComponentResult(array $params = [], array $result = []): array
    {
        if ($params['RELATED'])
        {
            $filter = [
                'ID' => $params['RELATED'],
                'IBLOCK_ID' => $params['IBLOCK_ID'],
                'ACTIVE' => 'Y',
                'AVAILABLE' => 'Y',
                '!PREVIEW_PICTURE' => false,
                '!IBLOCK_SECTION_ID' => false
            ];

            $select = [
                'ID',
                'NAME',
                'CODE',
                'IBLOCK_SECTION_ID',
                'PREVIEW_PICTURE',
                'DETAIL_PAGE_URL',
            ];

            $iterator = CIBlockElement::GetList([], $filter, false, false, $select);

            while ($item = $iterator->fetch())
            {
                $result['PHOTOS'][] = $item['PREVIEW_PICTURE'];
                $result['ITEMS'][$item['ID']] = Element::normalize($item);
            }

            if (Tools::isNonEmptyArray($result['ITEMS']))
            {
                $result['PHOTOS'] = Image::resizeMulti($result['PHOTOS'], 64, 64);
            }
        }

        return $result;
    }
}