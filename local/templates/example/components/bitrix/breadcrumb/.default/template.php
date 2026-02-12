<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Example\Base\Component\Tools;

/**
 * @global CMain $APPLICATION
 */

global $APPLICATION;

if (empty($arResult))
    return "";


$strReturn = '<nav role="navigation" class="breadcrumbs" itemscope itemtype="http://schema.org/BreadcrumbList">';

$itemSize = Tools::isNonEmptyArray($arResult) ? count($arResult) : 0;
for ($index = 0; $index < $itemSize; $index++)
{
    $title = htmlspecialcharsex($arResult[$index]["TITLE"]);
    $num = $index + 1;

    if ($arResult[$index]["LINK"] <> "" && $index != $itemSize - 1)
    {
        $strReturn .= '<span class="breadcrumbs__item" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem"><a class="link" href="' . $arResult[$index]["LINK"] . '"  title="' . $title . '" itemprop="item"><span itemprop="name">' . $title . '</span></a><meta itemprop="position" content="'.$num.'" /></span>';
    }
    else
    {
        $strReturn .= '<span class="breadcrumbs__item"  itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem"><span itemprop="name">' . $title . '</span> <meta itemprop="position" content="'.$num.'" /></span>';
    }
}

$strReturn .= '</nav>';

return $strReturn;