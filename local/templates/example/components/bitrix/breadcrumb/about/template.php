<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Example\Base\Component\Tools;

/**
 * @global CMain $APPLICATION
 */

global $APPLICATION;

if (empty($arResult))
    return "";

$strReturn = '';

$strReturn .= '<div class="about-page__breadcrumbs grid-container"><nav role="navigation" class="breadcrumbs breadcrumbs_theme_white" itemscope itemtype="http://schema.org/BreadcrumbList">';

$itemSize = Tools::isNonEmptyArray($arResult) ? count($arResult) : 0;
for ($index = 0; $index < $itemSize; $index++)
{
    $title = htmlspecialcharsex($arResult[$index]["TITLE"]);
    $num = $index + 1;

    if ($arResult[$index]["LINK"] <> "" && $index != $itemSize - 1)
    {
        $strReturn .= '<span class="breadcrumbs__item" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem"><a class="link link_theme_white" href="' . $arResult[$index]["LINK"] . '"  title="' . $title . '" itemprop="item"><span itemprop="name">' . $title . '</span></a><meta itemprop="position" content="'.$num.'" /></span>';
    }
    else
    {
        $strReturn .= '<span class="breadcrumbs__item link link_theme_white"  itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem"><span itemprop="name">' . $title . '</span> <meta itemprop="position" content="'.$num.'" /></span>';
    }
}
$strReturn .= '</nav></div>';

return $strReturn;