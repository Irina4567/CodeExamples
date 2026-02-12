<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Application;
use Bitrix\Iblock\ElementTable;
use Bitrix\Main\ORM\Query\Query;
use Example\Base\Component\Base;
use Example\Base\Component\Parameters;
use Example\Base\Component\Tools;
use Bitrix\Iblock\IblockTable;

class ExampleCareerListComponent extends Base
{
    public function onPrepareComponentParams($params)
    {
        $params = parent::onPrepareComponentparams($params);

        Parameters::parseIblockSettings($params);
        Parameters::parseElementsSettings($params);

        return $params;
    }

    protected function processComponentResult(array $params = [], array $result = []): array
    {
        $cache = Application::getInstance()->getTaggedCache();
        $cache->registerTag('iblock_id_' . $params['IBLOCK_ID']);

        $now = new \Bitrix\Main\Type\DateTime();

        $result['IBLOCK'] = IblockTable::query()
            ->setSelect(['DESCRIPTION'])
            ->where('ID', $params['IBLOCK_ID'])
            ->fetch();

        $result['ITEMS'] = ElementTable::query()
            ->setSelect($params['FIELD_CODE'])
            ->addSelect('ACTIVE_FROM')
            ->addSelect('ACTIVE_TO')
            ->where('IBLOCK_ID', $params['IBLOCK_ID'])
            ->where(Query::filter()
                ->logic('OR')
                ->where('ACTIVE_TO', '>=', $now)
                ->whereNull('ACTIVE_TO')
            )
            ->where(Query::filter()
                ->logic('OR')
                ->where('ACTIVE_FROM', '<=', $now)
                ->whereNull('ACTIVE_FROM')
            )
            ->where('WF_STATUS_ID', 1)
            ->whereNull('WF_PARENT_ELEMENT_ID')
            ->addOrder($params['SORT_BY1'], $params['SORT_ORDER1'])
            ->addOrder($params['SORT_BY2'], $params['SORT_ORDER2'])
            ->fetchAll();

        return $result;
    }
}