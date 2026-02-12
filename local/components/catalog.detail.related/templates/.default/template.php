<?php if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var ExampleCatalogDetailRelatedComponent|\Example\Base\Component\Base|CBitrixComponent $component */

use Example\Base\Component\Tools;
?>
<? if (Tools::isNonEmptyArray($arResult['ITEMS'])): ?>
    <div class="detailed-card__colors">
        <div class="detailed-card__line">
            <div class="detailed-card__line-title">Доступные цвета</div>
        </div>
        <nav class="thumbnails-nav">
            <? foreach ($arResult['ITEMS'] as $item): ?>
                <a class="thumbnails-nav__item<? if ($arParams['PRODUCT_ID'] == $item['ID']): ?> is-active<? endif ?>" href="<?= $item['DETAIL_PAGE_URL'] ?>">
                    <? if (is_array($arResult['PHOTOS'][$item['PREVIEW_PICTURE']])): ?>
                        <img class="thumbnails-nav__image" src="<?= $arResult['PHOTOS'][$item['PREVIEW_PICTURE']]['RESIZE']['SRC'] ?>" <?= $arResult['PHOTOS'][$item['PREVIEW_PICTURE']]['SRCSET'] ?>
                             alt="<?= \Bitrix\Main\Text\HtmlFilter::encode($item['NAME']) ?>">
                    <? else: ?>
                        <span class="photo-placeholder">
                            <img src="<?=MARKUP_PATH?>images/placeholder-promise.svg" alt="Фото в проявке" class="photo-placeholder__image">
                            <span class="photo-placeholder__text">Фото в проявке</span>
                        </span>
                    <? endif ?>
                </a>
            <? endforeach ?>
        </nav>
    </div>
<? endif ?>