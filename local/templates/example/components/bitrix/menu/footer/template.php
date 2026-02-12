<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
?>
<? if ($arResult): ?>
    <ul class="sitemap__list">
        <? foreach ($arResult as $item): ?>
            <li class="sitemap__item">
                <a class="link link_theme_white <?= $item['PARAMS']['CLASS'] ?>" <?= $item['PARAMS']['DATA'] ?> <? if ($item['PARAMS']['TARGET']): ?> target="<?= $item['PARAMS']['TARGET'] ?>" <? endif ?> <? if ($item['PARAMS']['REL']): ?> rel="<?= $item['PARAMS']['REL'] ?>" <? endif ?>href="<?= $item['LINK'] ?>"><?= $item['TEXT'] ?></a>
            </li>
        <? endforeach ?>
    </ul>
<? endif ?>