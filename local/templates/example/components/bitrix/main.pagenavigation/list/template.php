<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

/** @var PageNavigationComponent $component */
$component = $this->getComponent();
$this->setFrameMode(true);
?>
<? if ($arResult['PAGE_COUNT'] != $arResult['CURRENT_PAGE'] && $arResult['END_PAGE'] > $arResult['CURRENT_PAGE']): ?>
    <footer class="<?=!empty($arParams['CLASS_FOOTER']) ? $arParams['CLASS_FOOTER'] : 'events__footer'?> js-list-load">
        <? if ($arParams['THEMA'] == 'gray'): ?>
            <a class="button button_size_xs button_theme_x-light button_style_solid font-semibold" href="<?= htmlspecialcharsbx($component->replaceUrlTemplate($arResult['CURRENT_PAGE'] + 1)) ?>">
                <span class="button__text">Загрузить еще</span>
                <span class="button__loader loader"></span>
            </a>
        <? else: ?>
            <a class="button" href="<?= htmlspecialcharsbx($component->replaceUrlTemplate($arResult['CURRENT_PAGE'] + 1)) ?>">
                <span class="button__text">Загрузить еще</span>
            </a>
        <? endif; ?>
    </footer>
<? endif ?>
