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
/** @var ExampleCareerListComponent|\Example\Base\Component\Base|CBitrixComponent $component */
?>

<? ob_start(); ?>

    <div class="text-page text-page_narrow">
        #BREADCRUMB_COMPONENT#
        <div class="text-page__header container">
            <h1 class="text-page__title">Вакансии</h1>
        </div>
        <div class="text-page__main container typography">
            <p><?= $arResult['IBLOCK']['DESCRIPTION'] ?></p>
            <div class="vacancy-list">
                <? foreach ($arResult['ITEMS'] as $item): ?>
                    <div class="vacancy-list__item vacancy-card">
                        <div class="vacancy-card__main">
                            <div class="vacancy-card__title">
                                <span class="link js-career-add"
                                      data-target="/ajax/career/?vacancy=<?= $item['ID'] ?>"><?= $item['NAME'] ?></span>
                            </div>
                            <div class="vacancy-card__text">
                                <?= $item['PREVIEW_TEXT'] ?>
                            </div>
                        </div>
                        <div class="vacancy-card__footer">
                                <span class="button button_size_xs js-career-add"
                                      data-target="/ajax/career/?vacancy=<?= $item['ID'] ?>">
                                    <span class="button__text">Заполнить анкету</span>
                                </span>
                        </div>
                    </div>
                <? endforeach; ?>
                <div class="vacancy-list__item vacancy-card">
                    <div class="vacancy-card__main">
                        <div class="vacancy-card__title">
                            <a href="https://hh.ru/employer/976" rel="nofollow" target="_blank" class="link">
                                Вакансии на hh.ru
                                <svg role="img" viewBox="0 0 24 24" class="icon icon_arrow vacancy-card__icon icon_dir_tr">
                                    <path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10"
                                          d="M4 12h18"/>
                                    <path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10"
                                          d="M11 5l-7 7 7 7"/>
                                </svg>
                            </a>
                        </div>
                        <div class="vacancy-card__text">
                            Достойная белая зарплата. Стабильность и уверенное будущее.
                        </div>
                    </div>
                    <div class="vacancy-card__footer">
                        <a href="https://hh.ru/employer/976" rel="nofollow" target="_blank" class="button button_size_xs"
                           target="_blank">
                            <span class="button__text">Найти вакансию</span>
                        </a>
                    </div>
                </div>
            </div>
            <p>
                Не нашли интересной вакансии, но хотите работать в example? Присылайте резюме по адресу
                <a href='m&#97;i&#108;to&#58;&#106;&#111;b&#64;example&#46;&#114;u'>&#106;ob&#64;&#122;enden&#46;r&#117;</a>
                – возможно, мы сможем предложить то, что будет интересно именно Вам.
            </p>
        </div>
    </div>

<? $component->arResult['CACHED_TPL'] = ob_get_clean(); ?>
