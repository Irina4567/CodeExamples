<? if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/** @var array $arCurrentValues */

use Example\Base\Component\Parameters;

try
{
    $arComponentParameters = Parameters::init();

    Parameters::addIblockSettings($arComponentParameters, $arCurrentValues);
    Parameters::addElementsSettings($arComponentParameters);
}
catch(\Exception $e)
{
    ShowError($e->getMessage());
}