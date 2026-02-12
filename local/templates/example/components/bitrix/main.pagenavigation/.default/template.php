<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */
/** @var PageNavigationComponent $component */

use Example\Shop\Configuration;

$component = $this->getComponent();
$this->setFrameMode(true);

global $APPLICATION;

$firstPage = $APPLICATION->GetCurPageParam('', ['sorting', $arResult['ID']]);
$defaultSort = Configuration::getDefaultCatalogSort();
?>
<? if ($arResult['PAGE_COUNT'] != $arResult['CURRENT_PAGE']): ?>
    <div class="products-list__pager js-list-progress" data="<?=$arResult['ID']?>">
        <div class="progress-bar">
            <div class="progress-bar__text">
                Вы просмотрели <?= $arResult['LAST_RECORD'] ?> товаров из <?= $arResult['RECORD_COUNT'] ?>
            </div>
            <progress max="<?= $arResult['RECORD_COUNT'] ?>" value="<?= $arResult['LAST_RECORD'] ?>"
                      class="progress-bar__bar"></progress>
        </div>
    </div>
    <div class="products-list__load js-list-load" data="<?=$arResult['ID']?>">
        <a data-nav="<?=$arResult['ID']?>" href="<?= $arParams['CURRENT_SORTING'] == $defaultSort ?
                CHTTP::urlDeleteParams($component->replaceUrlTemplate($arResult["CURRENT_PAGE"] + 1), ['sorting']) : 
                htmlspecialcharsbx($component->replaceUrlTemplate($arResult["CURRENT_PAGE"] + 1));?>"
           class="button">
            <span class="button__text">Загрузить еще</span>
            <span class="button__loader loader loader_theme_dark"></span>
        </a>
    </div>
<? endif ?>

<div class="products-list__pagination pagination js-list-pagination" data="<?=$arResult['ID']?>">
    <? if ($arResult["CURRENT_PAGE"] > 1): ?>
        <a data-nav="<?=$arResult['ID']?>" href="<?= $firstPage ?>"
           class="pagination__item pagination__item_first" title="Первая">
            <svg
                    role="img"
                    viewBox="0 0 24 24"
                    class="icon icon_chevron pagination__icon icon_dir_l"
            >
                <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-miterlimit="10"
                        d="M8 10l4 4 4-4"
                />
            </svg>
            <svg
                    role="img"
                    viewBox="0 0 24 24"
                    class="icon icon_chevron pagination__icon icon_dir_l"
            >
                <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-miterlimit="10"
                        d="M8 10l4 4 4-4"
                />
            </svg>
        </a>
        <a data-nav="<?=$arResult['ID']?>" href="<?= $arResult["CURRENT_PAGE"] == 2 ?
                        $firstPage :
                        ($arParams['CURRENT_SORTING'] == $defaultSort ? 
                            CHTTP::urlDeleteParams($component->replaceUrlTemplate($arResult["CURRENT_PAGE"] - 1), ['sorting']) : 
                            htmlspecialcharsbx($component->replaceUrlTemplate($arResult["CURRENT_PAGE"] - 1)))?>"
           class="pagination__item pagination__item_prev">
            <svg
                    role="img"
                    viewBox="0 0 24 24"
                    class="icon icon_chevron pagination__icon icon_dir_l"
            >
                <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-miterlimit="10"
                        d="M8 10l4 4 4-4"
                />
            </svg>
            <span class="pagination__icon-label">Назад</span>
        </a>
    <? endif ?>

    <?
    $page = $arResult["START_PAGE"];
    while ($page <= $arResult["END_PAGE"]):
        ?>
        <? if ($page == $arResult["CURRENT_PAGE"]):?>
        <a data-nav="<?=$arResult['ID']?>" class="pagination__item is-active" href="#"><?= $page ?></a>
    <? else:?>
        <a data-nav="<?=$arResult['ID']?>" class="pagination__item"
           href="<?= $page == 1 ? 
            $firstPage : 
            ($arParams['CURRENT_SORTING'] == $defaultSort ? 
            CHTTP::urlDeleteParams($component->replaceUrlTemplate($page), ['sorting']) : 
            htmlspecialcharsbx($component->replaceUrlTemplate($page))) ?>"><?= $page ?></a>
    <? endif ?>
        <? $page++ ?>
    <? endwhile ?>

    <? if ($arResult["CURRENT_PAGE"] < $arResult["PAGE_COUNT"]): ?>
        <a data-nav="<?=$arResult['ID']?>" href="<?= $arParams['CURRENT_SORTING'] == $defaultSort ?
            CHTTP::urlDeleteParams($component->replaceUrlTemplate($arResult["CURRENT_PAGE"] + 1), ['sorting']) : 
            htmlspecialcharsbx($component->replaceUrlTemplate($arResult["CURRENT_PAGE"] + 1)) ?>"
           class="pagination__item pagination__item_next">
            <span class="pagination__icon-label">Вперед</span>
            <svg
                    role="img"
                    viewBox="0 0 24 24"
                    class="icon icon_chevron pagination__icon icon_dir_r"
            >
                <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-miterlimit="10"
                        d="M8 10l4 4 4-4"
                />
            </svg>
        </a>
        <a
                data-nav="<?=$arResult['ID']?>" class="pagination__item pagination__item_last"
                href="<?= $arParams['CURRENT_SORTING'] == $defaultSort ? 
                        CHTTP::urlDeleteParams($component->replaceUrlTemplate($arResult["PAGE_COUNT"]), ['sorting']) : 
                        htmlspecialcharsbx($component->replaceUrlTemplate($arResult["PAGE_COUNT"]))?>"
                title="Последняя"
        >
            <svg
                    role="img"
                    viewBox="0 0 24 24"
                    class="icon icon_chevron pagination__icon icon_dir_r"
            >
                <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-miterlimit="10"
                        d="M8 10l4 4 4-4"
                />
            </svg>

            <svg
                    role="img"
                    viewBox="0 0 24 24"
                    class="icon icon_chevron pagination__icon icon_dir_r"
            >
                <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-miterlimit="10"
                        d="M8 10l4 4 4-4"
                />
            </svg>
        </a>
    <? endif ?>
</div>
