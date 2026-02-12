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
/** @var ExampleCatalogDetailComponent|\Example\Base\Component\Base|CBitrixComponent $component */
use Example\Shop\Cache\YellowPrices;
use Example\Shop\Cache\HitProducts;
use Bitrix\Iblock\PropertyTable;
use Example\Base\Component\Tools;
?>

<? ob_start(); ?>
<div itemscope itemtype="http://schema.org/Product">
    <div class="product-page" data-id="<?=$arResult['ID']?>" data-product-url="<?=$arResult['DETAIL_PAGE_URL']?>"
     data-name="<?=$arResult['PROPERTIES']['CATALOG_NAME']['VALUE']?>" data-article="<?=$arResult['PROPERTIES']['ARTICLE']['VALUE']?>"
     data-price="<?=$arResult['PRICE_1']?>" data-variant="<?=$arResult['PROPERTIES']['COLORS_MAIN']['VALUE']?>"
     data-category="<?=$arResult['IPROPERTY_VALUES']['SECTION_PAGE_TITLE']?>"
     data-sizes="" data-dismensions="" data-dismensions-clothes="">
        <div class="product-page__inner">
            <div class="product-page__breadcrumbs">
                <nav role="navigation" class="breadcrumbs" itemscope itemtype="http://schema.org/BreadcrumbList">
                    <? foreach ($arResult['PATH'] as $key => $item):
                        $num = $key + 1;?>
                        <span class="breadcrumbs__item" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                                <a href="<?= $item['SECTION_PAGE_URL'] ?>" class="link" itemprop="item">
                                    <span itemprop="name"><?= $item['NAME'] ?></span>
                                    <meta itemprop="position" content="<?=$num?>" />
                                </a>
                            </span>
                    <? endforeach;
                    $num++;?>
                    <span class="breadcrumbs__item" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
                            <span itemprop="name">Арт. <?= $arResult['PROPERTIES']['ARTICLE']['VALUE'] ?></span>
                            <meta itemprop="position" content="<?=$num?>" />
                        </span>
                </nav>
            </div>
            <div class="product-page__main">
                <div class="product-page__preview">
                    <div class="product-page__badges">
                        <?if ($arParams['ONLINE_PAY_DISCOUNT'] > 0):?>
                            <? if ($arParams['ONLINE_PAY_LINK']):?>
                                <a href="<?=$arParams['ONLINE_PAY_LINK']?>" target="_blank" class="badge badge_link badge_theme_red badge_style_outline">−<?=$arParams['ONLINE_PAY_DISCOUNT']?>% при оплате онлайн</a>
                            <?else:?>
                                <span class="badge badge_theme_red badge_style_outline">−<?=$arParams['ONLINE_PAY_DISCOUNT']?>% при оплате онлайн</span>
                            <?endif?>
                        <?endif?>
                        <? if(!empty($arResult['PROPERTIES']['IS_NEW']['VALUE'])): ?>
                            <span class="badge badge_theme_green badge_style_outline">Новинка</span>
                        <? endif ?>
                        <?if (HitProducts::getInstance()->getByPrimary($arResult['ID'])):?>
                            <span class="badge badge_size_s badge_theme_lemon badge_style_bold">ХИТ</span>
                        <?endif?>
                    </div>

                    <? if($arResult['THUMBNAILS']): ?>
                        <div class="product-page__photos swiper-container">
                            <div class="swiper-wrapper">
                                <?
                                $item = reset($arResult['PHOTOS']);
                                $videoPhoto = $item['RESIZE']['SRC'] ;
                                ?>
                              <? if (!empty($arResult['PROPERTIES']['VIDEO']['VALUE']['path'])) :?>
                                  <div class="swiper-slide">
                                      <video class="product-page__video"
                                             controls
                                             muted
                                             playsinline
                                             loop
                                             preload="metadata"
                                             poster="<?=$videoPhoto?>">
                                          <source src="<?=$arResult['PROPERTIES']['VIDEO']['VALUE']['path']?>" type="video/mp4" />
                                      </video>
                                  </div>
                              <? endif; ?>
                                <?foreach ($arResult['PHOTOS'] as $item): ?>
                                    <a href="<?= isset($item['RETINA']) ? $item['RETINA']['SRC'] : CFile::GetFileSRC($item) ?>" data-size="<?= isset($item['RETINA']['WIDTH']) ? $item['RETINA']['WIDTH'] : $item['WIDTH'] ?>x<?= isset($item['RETINA']['HEIGHT']) ? $item['RETINA']['HEIGHT'] : $item['HEIGHT'] ?>" class="link swiper-slide">
                                        <img src="<?= $item['RESIZE']['SRC'] ?>" <?= $item['SRCSET'] ?> alt="<?= !$i++ ? $arResult['CARD_NAME'].' фото' : '' ?>"/>
                                    </a>
                                <?endforeach;?>
                              <? if (!empty($arResult['VIDEO_EXTRA'])) :?>
                                <? $item = reset($arResult['VIDEO_EXTRA']); ?>
                                  <div class="swiper-slide">
                                      <video class="product-page__video"
                                             controls
                                             muted
                                             playsinline
                                             loop
                                             preload="metadata"
                                             poster="<?=$item['poster']?>">
                                          <source src="<?=$item['path']?>" type="video/mp4" />
                                      </video>
                                  </div>
                              <? endif; ?>
                            </div>
                        </div>
                    <? else: ?>
                        <span class="photo-placeholder">
                                <img src="<?=MARKUP_PATH?>images/placeholder-promise.svg" alt="Фото в проявке" class="photo-placeholder__image">
                                <span class="photo-placeholder__text">Фото в проявке</span>
                            </span>
                    <? endif ?>

                    <? if(Tools::isNonEmptyArray($arResult['THUMBNAILS'])): ?>
                        <div class="product-page__thumbnails-wrapper">
                            <div class="product-page__thumbnails">
                                <button class="link link_style_button swiper-button-prev swiper-button-disabled">
                                    <svg role="img" viewBox="0 0 24 24" class="icon icon_chevron-large link__icon icon_dir_l">
                                        <path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                                <nav class="thumbnails-nav thumbnails-nav_swiper swiper-container">
                                  <?
                                  $item = reset($arResult['THUMBNAILS']);
                                  $videoPhoto = $item['RESIZE']['SRC'];
                                  ?>
                                    <div class="swiper-wrapper">
                                      <? if (!empty($arResult['PROPERTIES']['VIDEO']['VALUE']['path'])):?>
                                        <div class="thumbnail-card thumbnail-card_video test swiper-slide">
                                            <img src="<?=$videoPhoto?>" alt="" class="thumbnail-card__image">
                                        </div>
                                      <? endif; ?>
                                      <? foreach ($arResult['THUMBNAILS'] as $key => $item): ?>
                                        <a href="<?= isset($arResult['PHOTOS'][$key]['RETINA']) ? $arResult['PHOTOS'][$key]['RETINA']['SRC'] : CFile::GetFileSRC($arResult['PHOTOS'][$key]) ?>" class="thumbnails-nav__item swiper-slide">
                                            <img itemprop="image" src="<?= $item['RESIZE']['SRC'] ?>"  <?= $item['SRCSET'] ?> alt="" class="thumbnails-nav__image"/>
                                        </a>
                                      <? endforeach ?>
                                    </div>
                                </nav>
                                <button class="link link_style_button swiper-button-next swiper-button-disabled">
                                    <svg role="img" viewBox="0 0 24 24" class="icon icon_chevron-large link__icon icon_dir_r">
                                        <path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                            </div>
                            <? if (!empty($arResult['VIDEO_EXTRA'])) :?>
                                <div class="product-page__video-thumbnails js-extra-slides">
                                  <?
                                  $item = reset($arResult['VIDEO_EXTRA']);
                                  $videoPhoto = $item['poster'];
                                  ?>
                                    <div class="thumbnail-card thumbnail-card_video swiper-slide">
                                        <img src="<?=$videoPhoto?>" alt="" class="thumbnail-card__image">
                                    </div>
                                  <? if (count($arResult['VIDEO_EXTRA']) >= 2) :?>
                                    <button type="button" class="thumbnail-button">
                                        <span class="thumbnail-button__title">+ <?=count($arResult['VIDEO_EXTRA'])-1?></span>
                                        <span class="thumbnail-button__subtitle">видео</span>
                                    </button>
                                    <script data-id="thumbnails">
                                        [
                                          <?
                                          $idx = 0;
                                          foreach ($arResult['VIDEO_EXTRA'] as $videoItem):
                                          $idx++;
                                          ?>
                                                "<?= '<div class=\'thumbnail-card thumbnail-card_video swiper-slide\'>' .
                                                '<img src=\'' . $videoItem['poster'] . '\' class=\'thumbnail-card__image\'>' .
                                                '</div>'; ?>"
                                            <?if ($idx < count($arResult['VIDEO_EXTRA'])):?>
                                                ,
                                            <?endif;
                                            ?>
                                          <?php endforeach; ?>
                                        ]
                                    </script>
                                    <script data-id="slides">
                                        [
                                          <?
                                          $idx = 0;
                                          array_shift($arResult['VIDEO_EXTRA']);
                                          foreach ($arResult['VIDEO_EXTRA']  as $videoItem):
                                          $idx++; ?>
                                                    "<?= '<div class=\'swiper-slide\'>' .
                                                        '<video class=\'product-page__video\'' .
                                                        'controls muted playsinline loop preload=\'metadata\'' .
                                                        'poster=\''. $videoItem['poster'] . '\'>' .
                                                        '<source src=\''. $videoItem['path'] . '\' type=\'video/mp4\'>' .
                                                        '</video></div>'; ?>"
                                              <?if ($idx < count($arResult['VIDEO_EXTRA'])):?>
                                                ,
                                              <?endif;?>
                                          <? endforeach; ?>
                                          ]
                                    </script>
                                  <?endif;?>
                                </div>
                            <?endif;?>
                        </div>
                    <? endif ?>
                </div>
                <div class="product-page__details">
                    <div class="detailed-card">
                        <div class="detailed-card__fav">
                            #FAVORITE_<?= $arResult['ID'] ?>#
                        </div>
                        <a class="link detailed-card__brand" href="<?= $arResult['VALUES'][$arResult['PROPERTIES']['BRANDS']['VALUE']]['URL'] ?>"><?= $arResult['VALUES'][$arResult['PROPERTIES']['BRANDS']['VALUE']]['NAME'] ?></a>
                        <div class="detailed-card__title">
                            <span itemprop="name">
                                <?= $arResult['CARD_NAME_SHORT'] ?: $arResult['NAME'] ?>
                            </span>
                        </div>
                        <? if(!empty($arResult['IPROPERTY_VALUES']['ELEMENT_META_DESCRIPTION'])): ?>
                            <meta itemprop="description" content="<?=$arResult['IPROPERTY_VALUES']['ELEMENT_META_DESCRIPTION']?>" />
                        <? endif ?>
                        <div itemprop="offers" class="detailed-card__price product-price product-price_size_l" itemscope itemtype="http://schema.org/Offer">
                            <meta itemprop="priceCurrency" content="RUB" />
                            <meta itemprop="price" content="<?= $arResult['PRICE_1']?>" />
                            #AVAILABILITY#
                            <? if ($arResult['DISCOUNT']): ?>
                                <del class="product-price__old"><?= CCurrencyLang::CurrencyFormat($arResult['PRICE_2'], 'RUB') ?></del>
                            <? endif ?>
                            <span class="product-price__badges">
                                <? if ($arResult['DISCOUNT']): ?>
                                    <span class="product-price__badge badge badge_theme_red">– <?= intval($arResult['DISCOUNT']) ?>%</span>
                                <? endif ?>
                                <span class="product-price__badge badge badge_theme_light">#SHOW_NOW_TIMES_TEXT#</span>
                            </span>
                            #BADGES_<?= $arResult['ID'] ?>#
                            <div class="product-card__spacer-small"></div>
                            <span class="product-price__current <?=YellowPrices::getInstance()->getByPrimary($arResult['ID']) ? 'product-price_theme_yellow' : ''?>"><?= CCurrencyLang::CurrencyFormat($arResult['PRICE_1'], 'RUB') ?></span>
                            <div class="product-price__footer">
                                <? if ($arResult['DISCOUNT']): ?>
                                    <div class="product-price__note">Ваша
                                        экономия <?= round($arResult['PRICE_2'] - $arResult['PRICE_1']) ?> руб.
                                    </div>
                                    <? if (!$arParams['ENABLE_USAGE_BONUSES']): ?>
                                        <div class="product-price__note">
                                            Цена с учетом примененных бонусов
                                        </div>
                                    <? endif ?>
                                <? endif ?>
                                <?if (!empty($arResult['POSSIBLE_MARKETING_ACTIONS'])):?>
                                    <div class="product-price__flash">
                                        <svg role="img" viewBox="0 0 24 24" class="icon icon_lightning product-price__flash-icon">
                                            <path d="M14.518 2L6 13.636h5.1L9.481 22 18 10.364h-5.1L14.519 2z" fill="currentColor"></path>
                                        </svg>
                                        <div class="product-price__flash-text">
                                            <?=$arResult['POSSIBLE_MARKETING_ACTIONS'][0]['name']?>
                                        </div>
                                    </div>
                                <?endif?>
                            </div>
                        </div>
                        <div class="detailed-card__rating">
                            #RATING_<?=$arResult['ID']?>#
                        </div>
                        #RELATED_COMPONENT#
                        <div class="js-catalog-detail-actions">
                            #SIZES_COMPONENT#
                            #ACTIONS_COMPONENT#
                            #FAST_ORDER#
                        </div>
                        #DELIVERY_INFO#
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tabbed-section">
        <div class="tabbed-section__header tabbed-section__header_theme_dark">
            <div class="tabbed-section__nav">
                <a href="#info" class="tabbed-section__tab is-active">
                    <span class="tabbed-section__tab-label">О товаре</span>
                </a>
                #AVAILABILITY_TAB#
                #REVIEWS_TAB#
            </div>
        </div>
        <div class="tabbed-section__main">
            <div class="tabbed-section__item common-section" id="info">
                <div class="common-section__inner product-info">
                    <div class="product-info__header">
                        <div class="product-info__title">Информация о товаре</div>
                    </div>
                    <div class="product-info__main">
                        <div class="product-info__summary js-toggle-list">
                            <div class="summary-row">
                                <div class="summary-title">Полное название</div>
                                <div class="summary-value">
                                    <h1><?= $arResult['CARD_NAME'] ?></h1>
                                </div>
                            </div>
                            <?
                                $showProperties = array_slice($arResult['SHOW_PROPERTIES'], 0, $arParams['SHOW_PROPERTIES_COUNT']);
                                $hideProperties = array_slice($arResult['SHOW_PROPERTIES'], $arParams['SHOW_PROPERTIES_COUNT']);
                            ?>
                            <!-- Видимые свойства (первые N элементов) -->
                            <? foreach ($showProperties as $code): ?>
                                <? if(!empty($arResult['PROPERTIES'][$code]['VALUE'])): ?>
                                    <div class="summary-row">
                                        <div class="summary-title"><?= $arResult['PROPERTIES'][$code]['NAME'] ?></div>
                                        <div class="summary-value">
                                            <? if ($arResult['PROPERTIES'][$code]['PROPERTY_TYPE'] === PropertyTable::TYPE_ELEMENT): ?>
                                                <?= $arResult['VALUES'][$arResult['PROPERTIES'][$code]['VALUE']]['NAME'] ?>
                                            <? else: ?>
                                                <?= $arResult['PROPERTIES'][$code]['VALUE'] ?>
                                            <? endif ?>
                                        </div>
                                    </div>
                                <? endif ?>
                            <? endforeach ?>
                            
                            <!-- Скрытый блок (остальные свойства + TAGS_LIST) -->
                            <div class="summary-hidden-block js-hidden-block" style="display: none;">
                                <? foreach ($hideProperties as $code): ?>
                                    <? if(!empty($arResult['PROPERTIES'][$code]['VALUE'])): ?>
                                        <div class="summary-row">
                                            <div class="summary-title"><?= $arResult['PROPERTIES'][$code]['NAME'] ?></div>
                                            <div class="summary-value">
                                                <? if ($arResult['PROPERTIES'][$code]['PROPERTY_TYPE'] === PropertyTable::TYPE_ELEMENT): ?>
                                                    <?= $arResult['VALUES'][$arResult['PROPERTIES'][$code]['VALUE']]['NAME'] ?>
                                                <? else: ?>
                                                    <?= $arResult['PROPERTIES'][$code]['VALUE'] ?>
                                                <? endif ?>
                                            </div>
                                        </div>
                                    <? endif ?>
                                <? endforeach ?>
                                <? if (!empty($arResult['PROPERTIES']['TAGS_LIST']['VALUE'])): ?>
                                    <div class="summary-row__tags">
                                        <div class="summary-title">Будут интересны</div>
                                        <div class="summary-value summary-value__tags">
                                            <? foreach ($arResult['PROPERTIES']['TAGS_LIST']['DESCRIPTION'] as $id => $tag): ?>
                                                <a href="<?= $arResult['PROPERTIES']['TAGS_LIST']['VALUE'][$id]?>"><?= $tag?></a><?= ($tag === end($arResult['PROPERTIES']['TAGS_LIST']['DESCRIPTION']) ? '' : ', ') ?>
                                            <? endforeach ?>
                                        </div>
                                    </div>
                                <? endif ?>
                            </div>
                            
                            <!-- Кнопка переключения -->
                            <? if (count($arResult['SHOW_PROPERTIES']) > $arParams['SHOW_PROPERTIES_COUNT']): ?>
                                <div class="summary-row toggle-row summary-button link link_theme_green js-toggle-button" data-title-open="Показать все" data-title-closed="Свернуть">
                                    Показать все
                                </div>
                            <? endif ?>
                        </div>
                        <div class="product-info__content typography">
                            <? if($arResult['PREVIEW_TEXT'] && $arResult['PREVIEW_TEXT'] !== '-'): ?>
                                <div class="h3">Описание</div>
                                <p><?= html_entity_decode(htmlspecialcharsback($arResult['PREVIEW_TEXT'])) ?></p>
                            <? endif ?>
                            #HERO_PRODUCT_DETAIL_AFTER_DESCRIPTION#
                            <? if($arResult['PROPERTIES']['BRANDS']['VALUE']):?>
                                <div class="h3">Бренд <span itemprop="brand"><?= $arResult['VALUES'][$arResult['PROPERTIES']['BRANDS']['VALUE']]['NAME'] ?></span></div>
                                <p><!--noindex--><?= $arResult['VALUES'][$arResult['PROPERTIES']['BRANDS']['VALUE']]['TEXT'] ?><!--/noindex--></p>
                            <? endif ?>
                            #HERO_PRODUCT_DETAIL_AFTER_BRAND#
                        </div>
                    </div>
                </div>
            </div>
            #AVAILABILITY_SECTION#
            #REVIEWS_SECTION#
        </div>
    </div>
    <div class="detailed-preview">
        <div class="detailed-preview__main">
            <div class="detailed-preview__title"><?= $arResult['PROPERTIES']['CATALOG_NAME']['VALUE'] ? $arResult['PROPERTIES']['CATALOG_NAME']['VALUE'] : $arResult['NAME'] ?></div>
            <div class="detailed-preview__price product-price product-price_size_s">
                <? if ($arResult['DISCOUNT']): ?>
                    <del class="product-price__old"><?= CCurrencyLang::CurrencyFormat($arResult['PRICE_2'], 'RUB') ?></del>
                <? endif ?>
                <span class="product-price__current <?=YellowPrices::getInstance()->getByPrimary($arResult['ID']) ? 'product-price_theme_yellow' : ''?>"><?= CCurrencyLang::CurrencyFormat($arResult['PRICE_1'], 'RUB') ?></span>
            </div>
        </div>
        <button class="button button_theme_green button_size_xs button_style_solid js-sizeModalToggle">
            <span class="button__text">В корзину</span>
        </button>
    </div>
</div>
<script>
    window.addEventListener('load', function () {
        if (window.metrika != undefined)
        {
            window.metrika.addProduct(<?= (int)$arResult['ID'] ?>, {
                "id": "<?= CUtil::JSEscape($arResult['PROPERTIES']['ARTICLE']['VALUE']) ?>",
                "name" : "<?= CUtil::JSEscape($arResult['NAME']) ?>",
                "price": <?= (float)$arResult['PRICE_1']?>,
                "brand": "<?= CUtil::JSEscape($arResult['VALUES'][$arResult['PROPERTIES']['BRANDS']['VALUE']]['NAME']) ?>",
                "category": "<?= CUtil::JSEscape(implode('/', array_column((array)$arResult['PATH'], 'NAME'))) ?>",
                "variant" : "<?= CUtil::JSEscape($arResult['VALUES'][$arResult['PROPERTIES']['COLORS']['VALUE']]['NAME']) ?>"
            });
            window.metrika.actionDetail(<?= (int)$arResult['ID'] ?>);
        }
    });
</script>
#RETAILROCKET_BLOCK#


<? $component->arResult['CACHED_TPL'] = ob_get_clean(); ?>

<? ob_start(); ?>
<div class="pswp pswp_product"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">
    <div class="pswp__bg"></div>
    <div class="pswp__scroll-wrap">
        <div class="pswp__container">
            <div class="pswp__item"></div>
            <div class="pswp__item"></div>
            <div class="pswp__item"></div>
        </div>

        <div class="pswp__ui pswp__ui--hidden">
            <div class="pswp__top-bar">
                <div class="pswp__actions">
                </div>

                <div class="pswp__counter"></div>

                <button
                        class="pswp__button pswp__button--close button button_theme_light"
                        title="Закрыть (Esc)"
                >
                    <svg
                            role="img"
                            viewBox="0 0 24 24"
                            class="icon icon_close button__icon"
                    >
                        <path
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-miterlimit="10"
                                d="M16.98 17l-10-10"
                        />
                        <path
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-miterlimit="10"
                                d="M6.98 17l10-10"
                        />
                    </svg>
                </button>

                <button
                        class="pswp__button pswp__button--share"
                        title="Share"
                ></button>

                <button
                        class="pswp__button pswp__button--fs"
                        title="Toggle fullscreen"
                ></button>

                <button
                        class="pswp__button pswp__button--zoom"
                        title="Zoom in/out"
                ></button>

                <div class="pswp__preloader">
                    <div class="pswp__preloader__icn">
                        <div class="pswp__preloader__cut">
                            <div class="pswp__preloader__donut"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                    class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap"
            >
                <div class="pswp__share-tooltip"></div>
            </div>

            <button
                    class="pswp__button pswp__button--arrow--left"
                    title="Previous (arrow left)"
            ></button>

            <button
                    class="pswp__button pswp__button--arrow--right"
                    title="Next (arrow right)"
            ></button>

            <div class="pswp__caption">
                <div class="pswp__caption__center"></div>
            </div>

            <div class="pswp__card">
                <div class="detailed-card detailed-card_type_basic">
                    <div class="detailed-card__fav">
                        #FAVORITE_<?= $arResult['ID'] ?>#
                    </div>
                    <div class="detailed-card__title"><?= $arResult['PROPERTIES']['CATALOG_NAME']['VALUE'] ? $arResult['PROPERTIES']['CATALOG_NAME']['VALUE'] : $arResult['NAME'] ?></div>
                    <div class="detailed-card__price product-price product-price_size_l">
                        <? if ($arResult['DISCOUNT']): ?>
                            <del class="product-price__old"><?= CCurrencyLang::CurrencyFormat($arResult['PRICE_2'], 'RUB') ?></del>
                        <? endif ?>
                        <span class="product-price__badges">
                                <? if ($arResult['DISCOUNT']): ?>
                                    <span class="product-price__badge badge badge_theme_red">– <?= intval($arResult['DISCOUNT']) ?>%</span>
                                <? endif ?>
                            </span>
                        <span class="product-price__current <?=YellowPrices::getInstance()->getByPrimary($arResult['ID']) ? 'product-price_theme_yellow' : ''?>"><?= CCurrencyLang::CurrencyFormat($arResult['PRICE_1'], 'RUB') ?></span>
                        <? if ($arResult['DISCOUNT']): ?>
                            <div class="product-price__note">Ваша
                                экономия <?= round($arResult['PRICE_2'] - $arResult['PRICE_1']) ?> руб.
                            </div>
                        <? endif ?>
                    </div>

                    <div class="js-catalog-detail-actions">
                        #SIZES_COMPONENT#
                        #ACTIONS_COMPONENT#
                    </div>
                </div>
            </div>

            <nav class="pswp__thumbnails thumbnails-nav">
                <? foreach ($arResult['THUMBNAILS'] as $key => $item):?>
                    <a href="<?= isset($arResult['PHOTOS'][$key]['RETINA']) ? $arResult['PHOTOS'][$key]['RETINA']['SRC'] : CFile::GetFileSRC($arResult['PHOTOS'][$key]) ?>" class="thumbnails-nav__item">
                        <img src="<?= $item['RESIZE']['SRC'] ?>"  <?= $item['SRCSET'] ?> alt="" class="thumbnails-nav__image"/>
                    </a>
                <? endforeach ?>
            </nav>
        </div>
    </div>
</div>

<div class="modal-container" id="dolyami-modal">
    <div class="shelf-modal dolyami-modal">
        <button role="button" class="shelf-modal__close link link_style_button js-sidebar-close">
            <svg role="img" viewBox="0 0 24 24" class="icon icon_close-large link__icon">
                <path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M19 19L5 5"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M5 19L19 5"/>
            </svg>
        </button>
        <div class="shelf-modal__main">
            <div class="dolyami-info">
                <div class="dolyami-info__badge dolyami-badge">
                    <svg role="img" viewBox="0 0 52 8" class="icon icon_dolyami dolyami-badge__image">
                        <g fill="currentColor"><path d="M9.13 0H7.95v6.642h1.18V0z"></path><path d="M1.178 1.358H0V8h1.178V1.358z"></path><path d="M3.828.906H2.65v6.641h1.178V.906z"></path><path d="M6.479.453H5.3v6.641h1.178V.453z"></path><path d="M41.94 3.819l-2-2.246h-1.17v5.2h1.221V3.454l1.827 1.966h.226l1.795-1.966v3.317h1.222V1.573h-1.17L41.94 3.82z"></path><path d="M50.88 1.573l-3.028 3.38v-3.38h-1.221v5.2h1.119l3.027-3.38v3.38H52v-5.2h-1.12z"></path><path d="M32.191 3.476c0 .827.449 1.48 1.137 1.753l-1.29 1.543h1.494l1.175-1.404h1.27v1.404H37.2V1.573h-3.11c-1.16 0-1.898.8-1.898 1.903zm3.787-.758v1.538h-1.662c-.555 0-.853-.312-.853-.77 0-.457.308-.77.853-.77l1.662.002z"></path><path d="M26.514 2.613c-.075 1.788-.449 2.942-1.18 2.942h-.184v1.248l.196.011c1.467.083 2.278-1.217 2.411-4.056h1.93v4.014h1.22V1.573h-4.352l-.041 1.04z"></path><path d="M21.915 1.5c-1.652 0-2.84 1.155-2.84 2.672 0 1.57 1.292 2.684 2.84 2.684 1.611 0 2.864-1.176 2.864-2.684 0-1.507-1.253-2.671-2.864-2.671zm0 4.108c-.934 0-1.57-.614-1.57-1.436 0-.842.637-1.439 1.57-1.439s1.59.625 1.59 1.44c0 .814-.666 1.435-1.59 1.435z"></path><path d="M17.78 1.583h-4.312l-.04 1.04c-.062 1.498-.45 2.922-1.181 2.943l-.339.01V8h1.232V6.773h4.28V8h1.242V5.566h-.883V1.583zm-1.222 3.983H13.95c.441-.676.678-1.653.719-2.797h1.888v2.797z"></path></g>
                    </svg>
                </div>
                <div class="dolyami-info__title">Оплатите 25% от стоимости покупки</div>
                <div class="dolyami-info__subtitle">Оставшиеся 3 части спишутся автоматически с шагом в две недели</div>
                <div class="dolyami-info__feats">
                    <div class="dolyami-info__feats-item">
                        <img src="<?=MARKUP_PATH?>images/dolyami-feat-1.svg" alt="" class="dolyami-info__feats-icon" />
                        <div class="dolyami-info__feats-title">Возможен сервисный сбор со стороны платежного сервиса</div>
                    </div>
                    <div class="dolyami-info__feats-item">
                        <img src="<?=MARKUP_PATH?>images/dolyami-feat-2.svg" alt="" class="dolyami-info__feats-icon"/>
                        <div class="dolyami-info__feats-title">Как обычная оплата картой</div>
                    </div>
                </div>
                <div class="dolyami-info__steps dolyami-steps">
                    <div class="dolyami-steps__item is-active">
                        <div class="dolyami-steps__title"><?= $arResult['DOLYAME_PRICE_FORMATTED'] ?></div>
                        <div class="dolyami-steps__subtitle">Сегодня</div>
                    </div>
                    <div class="dolyami-steps__item">
                        <div class="dolyami-steps__title"><?= $arResult['DOLYAME_PRICE_FORMATTED'] ?></div>
                        <div class="dolyami-steps__subtitle">Через 2 недели</div>
                    </div>
                    <div class="dolyami-steps__item">
                        <div class="dolyami-steps__title"><?= $arResult['DOLYAME_PRICE_FORMATTED'] ?></div>
                        <div class="dolyami-steps__subtitle">Через 4 недели</div>
                    </div>
                    <div class="dolyami-steps__item">
                        <div class="dolyami-steps__title"><?= $arResult['DOLYAME_LAST_PRICE_FORMATTED'] ?></div>
                        <div class="dolyami-steps__subtitle">Через 6 недель</div>
                    </div>
                </div>
                <div class="dolyami-info__note">Соберите корзину на общую сумму до 30 000 ₽ и выберите способ оплаты Долями при оформлении заказа</div>
                <div class="dolyami-info__more">
                    <a class="button button_style_solid button_theme_x-light" href="/service/payment/dolyame/" target="_blank">
                        <span class="button__text">Подробнее о сервисе Долями</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-container modal" id="chastyami-modal">
    <div class="modal__content chastyami-modal">
        <div class="chastyami-modal__header">
            <div class="chastyami-modal__logo">
                <img src="<?=MARKUP_PATH?>images/plait-logo.svg" alt=""/>
            </div>
            <button role="button" class="chastyami-modal__close button button_size_s js-sidebar-close">
                <svg role="img" viewBox="0 0 24 24" class="icon icon_close-large button__icon">
                    <path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M19 19L5 5"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M5 19L19 5"/>
                </svg>
            </button>
        </div>
        <div class="chastyami-modal__main">
            <div>
                <div class="banks-badge text-body">
                    <div class="banks-badge__label">Для клиентов всех банков</div>
                    <div class="banks-badge__logos">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="24" height="24" rx="12" fill="#EE3424"/>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M12.009 4.5C13.0169 4.5 13.3336 5.22193 13.5983 5.94385C13.7108 6.24974 16.3286 13.4183 16.4065 13.6331C16.4285 13.6933 16.4141 13.7915 16.3215 13.8272C16.2288 13.8618 14.8686 14.3916 14.7935 14.4195C14.7183 14.4475 14.6336 14.4062 14.6059 14.3314C14.578 14.2566 14.0142 12.694 13.9505 12.5193H10.0721C10.0081 12.694 9.43844 14.2599 9.41225 14.3314C9.38641 14.4028 9.30444 14.4508 9.22504 14.4195C9.1453 14.3883 7.77885 13.8584 7.69817 13.8272C7.62006 13.797 7.58405 13.7078 7.61211 13.6331C7.70799 13.3645 10.286 6.31148 10.418 5.94385C10.6732 5.2335 11.0014 4.5 12.009 4.5ZM7.40468 17.3254C7.32341 17.3254 7.25781 17.3934 7.25781 17.477V19.1515C7.25781 19.2352 7.32353 19.3021 7.40468 19.3021H16.6136C16.6943 19.3021 16.7593 19.2352 16.7593 19.1515V17.477C16.7593 17.3933 16.6943 17.3254 16.6136 17.3254H7.40468ZM12.0014 6.84059L10.6897 10.7783H13.3337L12.0176 6.84059H12.0014Z" fill="white"/>
                        </svg>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="24" height="24" rx="12" fill="#FFDD2D"/>
                            <g clip-path="url(#clip0_3646_69506)">
                                <path d="M20.955 11.5131L21.1914 10.7409L20.4092 10.7659C20.3431 10.7659 19.8627 10.752 19.3967 10.4072C19.4314 10.4107 19.4661 10.4156 19.5016 10.4156C19.9813 10.4156 20.4453 10.1208 20.6313 9.69954L20.9679 8.93837C20.5461 8.94394 20.1605 8.88973 20.1605 8.88973C20.1571 8.88904 19.8532 8.84942 19.5016 8.4831C19.2495 8.22032 18.9374 8.08129 18.5994 8.08129C18.4516 8.08129 18.3194 8.10842 18.2056 8.14528C18.2233 8.08339 18.2403 8.02081 18.2499 7.95617C18.3575 7.2437 17.9078 6.7001 17.9078 6.70081L17.3198 5.9577L16.9553 6.83079C16.9539 6.83358 16.8619 7.03794 16.697 7.13804C16.6473 6.88154 16.5253 6.59306 16.2643 6.31708C15.7723 5.79712 15.1734 5.71999 14.86 5.71999C14.7148 5.71999 14.6113 5.73597 14.5861 5.74015L13.876 5.88264C13.9169 5.72068 14.0041 5.43916 14.1636 5.18541L14.5554 4.56259L13.5694 4.67728L13.2553 3.99678L12.6475 4.31653L12.0854 3.75L11.5246 4.31653L10.9147 3.99678L10.6013 4.67728L9.616 4.56259L10.0085 5.18541C10.1679 5.43916 10.2552 5.71999 10.2954 5.88193L9.61808 5.74569L9.59488 5.74151C9.56081 5.73597 9.45794 5.71999 9.31209 5.71999C8.99868 5.71999 8.39974 5.79784 7.90913 6.31708C7.64746 6.59235 7.52551 6.88154 7.47508 7.13804C7.31156 7.03933 7.22025 6.83773 7.22025 6.83773L6.85501 5.9598L6.25744 6.70775C6.18455 6.80438 5.8241 7.31526 5.92217 7.95758C5.93243 8.02153 5.9488 8.08408 5.9665 8.14594C5.8534 8.1091 5.72116 8.08201 5.57333 8.08201C5.23538 8.08201 4.92328 8.22105 4.6705 8.48379C4.32024 8.84873 4.01774 8.88973 4.02045 8.88973C4.02045 8.88973 3.70084 8.94814 3.20618 8.93909L3.54077 9.70026C3.72676 10.1222 4.19149 10.4162 4.6705 10.4162C4.70661 10.4162 4.74135 10.4114 4.77679 10.4079C4.31206 10.7526 3.83171 10.7666 3.77381 10.7673L2.97656 10.7409L3.21778 11.5124C3.33906 11.9101 3.74447 12.569 4.52126 12.6399C4.43676 13.0014 4.24939 13.4059 3.83785 13.5804L3.24437 13.83L3.568 14.4049C3.7506 14.7149 4.17922 15.0777 4.78973 15.0777C4.92191 15.077 5.04932 15.0638 5.17201 15.0374C5.20332 15.1792 5.24286 15.321 5.28919 15.4614C5.47113 16.0133 5.31437 16.3985 5.31236 16.4026L5.01934 17.0289L5.67348 17.2048C5.68166 17.2076 5.87925 17.2625 6.12661 17.2625C6.23906 17.2625 6.34603 17.2507 6.44688 17.2264C6.5232 17.2083 6.59609 17.1839 6.66627 17.1548C6.75077 17.3098 6.85367 17.4509 6.97361 17.5774C7.39263 18.016 7.98611 18.2384 8.73839 18.2384H8.74111L9.27806 18.2315L8.16875 18.7014L9.01092 19.1164C9.31688 19.2686 9.68008 19.4487 10.0493 19.5863L9.94443 19.8797L10.2347 20.0145C10.2606 20.0263 10.8187 20.2814 11.7467 20.3356C11.7467 20.3356 11.9709 20.3461 12.0942 20.3461C12.2176 20.3461 12.439 20.335 12.439 20.335C13.3609 20.2794 13.9149 20.027 13.9408 20.0145L14.2317 19.8789L14.1254 19.5849C14.5057 19.4431 14.8818 19.2561 15.1748 19.1101L16.0013 18.7007L14.8954 18.2301L15.4344 18.2371C16.1873 18.2371 16.7815 18.0146 17.1999 17.5753C17.3191 17.4495 17.422 17.3084 17.5072 17.1534C17.5774 17.1826 17.6509 17.2069 17.7272 17.225C17.8274 17.2493 17.9344 17.2611 18.0468 17.2611C18.2901 17.2611 18.4897 17.2062 18.4952 17.2048L19.152 17.0275L18.8658 16.413C18.8591 16.3971 18.7023 16.0127 18.8843 15.46C18.9306 15.3189 18.9694 15.1771 19.0008 15.036C19.1241 15.0625 19.2529 15.0763 19.3858 15.0763C20.1632 15.0763 20.536 14.5181 20.6082 14.3972L20.9284 13.8286L20.3349 13.5798C19.9227 13.4053 19.736 13 19.6522 12.6393C20.4181 12.5725 20.8296 11.9135 20.955 11.5131ZM10.3472 6.14818L10.339 6.15026L10.3458 6.14121L10.3472 6.14818Z" fill="white"/>
                                <path d="M12.0848 6.11426C11.4565 6.11497 10.9857 6.3249 10.8828 6.57168L12.0848 7.05547L13.2867 6.57168C13.1845 6.3249 12.7137 6.11497 12.0848 6.11426Z" fill="white"/>
                                <path d="M12.0987 18.9217H12.0973H12.0871H12.0755H12.0749C11.694 18.9245 11.1699 18.8446 10.9172 18.7695L10.6133 19.6085C10.8136 19.6815 11.4923 19.8205 12.0871 19.8205C12.6806 19.8205 13.36 19.6808 13.5596 19.6085L13.2564 18.7695C13.0029 18.8453 12.4796 18.9245 12.0987 18.9217Z" fill="white"/>
                                <path d="M14.3959 18.0879C14.1696 18.2186 13.6648 18.4146 13.3711 18.5057L13.6177 19.1987C14.0722 19.0722 14.447 18.9241 14.757 18.7656L14.2453 18.5919L14.3959 18.0879Z" fill="white"/>
                                <path d="M9.77518 18.0879L9.92647 18.5919L9.41406 18.7656C9.72341 18.9241 10.1002 19.0722 10.5526 19.1987L10.7993 18.5057C10.507 18.4146 10.0014 18.2179 9.77518 18.0879Z" fill="white"/>
                                <path d="M12.086 5.31231C12.5595 5.31231 13.0243 5.42768 13.3813 5.63067C13.414 5.51874 13.4596 5.38318 13.5217 5.24141L13.3868 5.25806L13.245 5.27336L13.185 5.14198L13.0045 4.75271L12.6754 4.92791L12.5473 4.99463L12.4451 4.89174L12.0873 4.53027L11.7303 4.89174L11.6281 4.99463L11.5 4.92791L11.1688 4.75271L10.9903 5.14198L10.929 5.27336L10.7872 5.25806L10.6523 5.24141C10.7143 5.3839 10.7593 5.51874 10.7927 5.63067C11.1504 5.42768 11.6138 5.31231 12.086 5.31231Z" fill="white"/>
                                <path d="M19.3147 9.81156C19.376 9.8331 19.4387 9.84281 19.5007 9.84281C19.7685 9.84281 20.0274 9.66626 20.1167 9.464C20.1167 9.464 19.6254 9.4334 19.0974 8.88636C18.929 8.70909 18.7512 8.65625 18.5986 8.65625C18.3614 8.65625 18.1836 8.78416 18.1836 8.78416C18.8214 9.13034 18.9515 9.68643 19.3147 9.81156Z" fill="white"/>
                                <path d="M4.67 9.84281C4.73199 9.84281 4.7947 9.8331 4.85465 9.81156C5.21922 9.68643 5.35002 9.13034 5.98779 8.78416C5.98779 8.78416 5.80928 8.65625 5.5735 8.65625C5.42023 8.65625 5.24235 8.70909 5.07336 8.88636C4.54597 9.4334 4.05469 9.464 4.05469 9.464C4.1426 9.66626 4.40219 9.84281 4.67 9.84281Z" fill="white"/>
                                <path d="M19.4889 12.0704C19.4998 12.0711 19.5094 12.0711 19.5209 12.0711C20.1894 12.0711 20.4163 11.3406 20.4163 11.3406H20.4033C20.2807 11.3406 19.2865 11.3114 18.584 10.4C18.1214 9.80086 17.7425 9.27396 16.9937 9.06681L16.9201 9.05359L16.9037 8.97714C16.8833 8.86034 16.9616 8.75122 17.1395 8.63305C18.1725 7.94279 17.4713 7.06276 17.4713 7.06276C17.4713 7.06276 17.1763 7.76693 16.516 7.76693C16.5003 7.76693 16.4833 7.76624 16.467 7.76624C16.392 7.76207 16.3198 7.75928 16.2469 7.74331L16.1249 7.71894C16.1249 7.71894 16.313 7.19693 15.8592 6.71731C15.5171 6.35513 15.1008 6.29395 14.8602 6.29395C14.739 6.29395 14.6619 6.30995 14.6619 6.30995C14.8902 6.61441 15.0551 7.11908 14.7914 7.43049C14.5638 7.69812 14.0078 7.7113 14.0078 8.11032C14.0078 8.27923 14.1625 8.47664 14.4405 8.65391C15.2766 9.19121 16.1065 9.90374 16.4513 10.8588C16.8826 12.0503 16.3968 12.8406 15.7031 13.2939C15.7031 13.2939 15.9205 13.4982 16.236 13.5239C16.3 13.5302 16.3627 13.533 16.4213 13.533C17.087 13.533 17.4311 13.2146 17.4311 13.2146C17.4311 13.2146 17.3746 13.6546 17.0278 14.0633C16.7082 14.4408 16.2884 14.6626 15.6486 14.6723C15.6486 14.6723 15.6282 14.9754 15.9116 15.2374C16.0929 15.4028 16.5119 15.4571 16.5119 15.4571C16.5119 15.4571 15.7276 15.619 15.6411 16.8007C15.5941 17.441 15.4339 17.6634 15.4339 17.6634H15.4483C17.2683 17.6634 17.2212 16.0709 17.2212 16.0709C17.2212 16.0709 17.348 16.5422 17.8557 16.6652C17.9169 16.6819 17.9824 16.6882 18.0451 16.6882C18.2086 16.6882 18.3503 16.6492 18.3503 16.6492C18.3503 16.6492 18.0846 16.0771 18.3483 15.277C18.567 14.6132 18.5315 14.1211 18.5315 14.1211C18.5315 14.1211 18.7769 14.4992 19.3847 14.5027H19.3908C19.8971 14.5027 20.1178 14.1113 20.1178 14.1113C18.9043 13.5976 19.0242 11.9391 19.0242 11.9391C19.0242 11.9391 19.1816 12.0586 19.4889 12.0704ZM19.1237 13.8027C18.6304 13.5545 18.3183 12.8955 18.2427 12.6578C18.1609 13.9646 17.5354 14.8718 16.8043 15.7449C16.4247 16.1974 16.2925 16.6374 16.2925 16.6374C16.2925 16.6374 16.3654 16.139 16.6939 15.733C17.3759 14.8968 18.0239 13.8562 18.0723 12.653C18.1057 11.8132 17.8938 11.132 17.5633 10.571C17.748 11.1556 17.7221 11.8716 17.0945 12.5396C17.0945 12.5396 18.3435 11.0125 16.5971 9.44703C15.898 8.85129 15.1335 8.48359 14.7397 8.22292C16.1624 8.69632 16.8567 8.17496 16.8567 8.17496C16.4022 8.57677 15.8142 8.56979 15.4497 8.51209C15.5485 8.56146 15.6513 8.61288 15.7624 8.67336C16.9616 9.33788 18.0396 10.4313 18.2236 11.946V11.9342C18.5029 13.4211 19.1237 13.8027 19.1237 13.8027Z" fill="white"/>
                                <path d="M7.66218 15.4571C7.66218 15.4571 8.08124 15.4036 8.2625 15.2374C8.54526 14.9754 8.52551 14.6723 8.52551 14.6723C7.88499 14.6632 7.46597 14.4408 7.14431 14.0641C6.80023 13.6553 6.74299 13.2153 6.74299 13.2153C6.74299 13.2153 7.08708 13.5336 7.75211 13.5336C7.8121 13.5336 7.87409 13.5309 7.93817 13.5246C8.25362 13.4989 8.47166 13.2945 8.47166 13.2945C7.77803 12.8413 7.29151 12.0503 7.72213 10.8588C8.06763 9.90443 8.89686 9.19121 9.73293 8.65391C10.0109 8.47664 10.1656 8.27992 10.1656 8.11032C10.1656 7.7113 9.61028 7.69812 9.38271 7.43049C9.119 7.11908 9.28457 6.6137 9.51214 6.30995C9.51214 6.30995 9.43652 6.29395 9.31454 6.29395C9.07474 6.29395 8.65836 6.35513 8.31632 6.71731C7.86115 7.19693 8.04989 7.71894 8.04989 7.71894L7.92791 7.74331C7.85501 7.75928 7.78212 7.76207 7.70785 7.76624C7.69082 7.76624 7.6758 7.76693 7.65943 7.76693C6.99782 7.76693 6.70416 7.06347 6.70416 7.06347C6.70416 7.06347 6.00298 7.94351 7.03534 8.63374C7.21315 8.75191 7.2908 8.86107 7.27038 8.97782L7.25402 9.05431L7.17908 9.06749C6.4316 9.27465 6.05207 9.80158 5.58942 10.4008C4.88824 11.3107 3.89545 11.3406 3.77146 11.3406H3.75781C3.75781 11.3406 3.98471 12.0711 4.65316 12.0711C4.66406 12.0711 4.67358 12.0711 4.68519 12.0704C4.99252 12.0593 5.15062 11.9391 5.15062 11.9391C5.15062 11.9391 5.26915 13.5969 4.05697 14.1113C4.05697 14.1113 4.27773 14.5027 4.784 14.5027H4.7901C5.3986 14.4992 5.64324 14.1211 5.64324 14.1211C5.64324 14.1211 5.6078 14.6132 5.82581 15.277C6.08952 16.0771 5.82517 16.6492 5.82517 16.6492C5.82517 16.6492 5.9669 16.6882 6.12973 16.6882C6.1931 16.6882 6.25784 16.6819 6.3185 16.6652C6.82544 16.5422 6.95286 16.0709 6.95286 16.0709C6.95286 16.0709 6.90652 17.6634 8.72653 17.6634H8.73947C8.73947 17.6634 8.58003 17.441 8.5337 16.8007C8.44645 15.619 7.66218 15.4571 7.66218 15.4571ZM7.36987 15.7449C6.63875 14.8718 6.01391 13.9646 5.93146 12.6578C5.85582 12.8949 5.5451 13.5545 5.0518 13.8027C5.0518 13.8027 5.67184 13.4211 5.95054 11.9342V11.946C6.13519 10.432 7.21248 9.33788 8.41242 8.67336C8.52209 8.61223 8.62634 8.56073 8.72448 8.51209C8.35991 8.56979 7.77189 8.57677 7.31743 8.17496C7.31743 8.17496 8.01177 8.69632 9.43378 8.22292C9.03993 8.48359 8.27612 8.85129 7.57702 9.44703C5.82993 11.0125 7.0796 12.5396 7.0796 12.5396C6.45135 11.871 6.42613 11.1556 6.61082 10.571C6.27964 11.1327 6.0684 11.8132 6.10247 12.653C6.15018 13.8562 6.79818 14.8968 7.47891 15.733C7.808 16.1383 7.88227 16.6374 7.88227 16.6374C7.88227 16.6374 7.74869 16.1974 7.36987 15.7449Z" fill="white"/>
                                <path d="M10.7412 9.63538C10.7712 9.66808 10.8004 9.70354 10.8284 9.73896C10.8352 9.74732 10.8414 9.75496 10.8482 9.7647C10.874 9.80016 10.9007 9.83768 10.9258 9.87592C10.9313 9.88356 10.9367 9.89262 10.9429 9.90163C10.9736 9.9489 11.0022 9.99757 11.0308 10.0476C11.2931 10.5099 11.7135 10.7858 12.0863 10.7866C12.4597 10.7858 12.8787 10.5099 13.1424 10.0476C13.1717 9.99619 13.201 9.94614 13.2317 9.89953C13.2364 9.89262 13.2412 9.88635 13.2453 9.8794C13.2712 9.83978 13.2984 9.80088 13.3271 9.76329C13.3332 9.75496 13.3387 9.74801 13.3441 9.74109C13.3734 9.70422 13.4034 9.66808 13.434 9.63473C13.4395 9.62915 13.4436 9.6243 13.4483 9.62013C13.5819 9.48041 13.7414 9.37405 13.9499 9.31494L13.8572 9.26004H13.8517L13.4824 9.04108L13.1029 8.81934L12.089 9.38241L12.0863 9.38028L12.0842 9.38241L11.0696 8.81934L10.6908 9.04039L10.3208 9.25935H10.3167L10.2227 9.31426C10.4318 9.37336 10.5906 9.47831 10.7248 9.61803C10.731 9.62361 10.7351 9.62987 10.7412 9.63538ZM11.6761 9.59022H12.1053H12.5339V9.89055C12.4331 9.7647 12.2368 9.79042 12.2368 9.79042V10.2235C12.2368 10.2235 12.2443 10.4362 12.3172 10.5287H12.1053H11.8928C11.967 10.4369 11.9738 10.2235 11.9738 10.2235V9.79042C11.9738 9.79042 11.7783 9.7647 11.6761 9.89055V9.59022Z" fill="white"/>
                                <path d="M11.9994 9.00666V7.24869L10.9023 6.86914L11.192 8.57287L11.9994 9.00666ZM11.7636 7.68034V7.96257L11.7105 7.93754C11.7077 7.93544 11.6301 7.91741 11.4938 7.80757C11.2689 7.62961 11.2649 7.46555 11.2649 7.46555L11.7636 7.68034Z" fill="white"/>
                                <path d="M12.98 8.57287L13.2682 6.86914L12.1719 7.24869V9.00666L12.98 8.57287ZM12.4076 7.68034L12.9064 7.46627C12.9064 7.46627 12.9023 7.63029 12.6768 7.80826C12.5412 7.91806 12.4628 7.93617 12.4601 7.93823L12.407 7.96326V7.68034H12.4076Z" fill="white"/>
                                <path d="M10.4462 13.0834C10.5531 13.123 10.6826 13.1314 10.7487 13.1314C10.7514 13.123 10.7548 13.1126 10.7583 13.1001C10.7644 13.0799 10.7698 13.0605 10.7739 13.0382C10.7923 12.9409 10.7991 12.8304 10.8005 12.7595C10.7555 12.731 10.6921 12.6802 10.6567 12.6045C10.6158 12.5169 10.5579 12.4766 10.4727 12.4766C10.3624 12.4766 10.2438 12.544 10.1934 12.5759C10.1532 12.8186 10.3283 13.0389 10.4462 13.0834Z" fill="white"/>
                                <path d="M12.871 12.1504C12.6672 12.3763 12.2686 12.7697 12.2489 12.7899L12.225 12.8149L10.9652 12.7948C10.9645 12.922 10.944 13.0304 10.9243 13.1097C10.9209 13.1229 10.9174 13.1368 10.9141 13.1507L12.4131 13.4253C12.5691 13.3141 12.9984 12.9943 13.1647 12.8692C13.0433 12.6884 13.0318 12.4743 13.0591 12.3235C12.98 12.2713 12.9193 12.213 12.871 12.1504Z" fill="white"/>
                                <path d="M13.0435 10.6037C12.7532 10.8977 12.4745 11.0061 12.2259 11.0311C12.1809 11.036 12.1352 11.0388 12.0889 11.0388H12.0855H12.0827C12.0364 11.0388 11.9901 11.036 11.9451 11.0311C11.9015 11.027 11.8559 11.02 11.8102 11.0096C11.7938 11.0757 11.7734 11.214 11.832 11.3447C11.8845 11.4635 11.9914 11.5518 12.1475 11.6102L12.1999 11.631L12.2006 11.6887C12.2006 11.7061 12.2129 12.0801 12.6129 12.1837C12.6783 12.1149 12.7376 12.053 12.7812 12.0015C12.6994 11.8055 12.7423 11.6053 12.8609 11.5073C12.8554 11.5282 12.8037 12.0189 13.1893 12.201L13.2527 12.2316L13.2336 12.3005C13.2275 12.3213 13.0987 12.7961 13.5654 12.9726L13.6479 13.0046L13.6111 13.0866C13.6029 13.1047 13.4196 13.5357 13.8509 13.7804H14.7865V13.0227C14.454 12.9809 14.3129 12.7085 14.2768 12.5153C14.1221 12.4881 14.0022 12.42 13.9205 12.3088C13.7242 12.0454 13.8932 11.8041 13.8952 11.7909C13.8945 11.793 13.8952 12.0502 14.0506 12.2087C14.1276 12.2851 14.2189 12.3442 14.3572 12.3575L14.4254 12.3637L14.4315 12.4346C14.4329 12.4499 14.4703 12.7975 14.7872 12.8524L14.7865 11.305C14.7865 11.0652 14.8553 10.824 14.9378 10.6016H13.0435V10.6037Z" fill="white"/>
                                <path d="M10.5252 11.3127L10.5 12.2983L10.6097 12.315L10.8782 11.3697L10.7419 11.0791L10.5252 11.3127Z" fill="white"/>
                                <path d="M13.4856 15.8339C13.4938 15.8339 13.5033 15.8353 13.5122 15.8374C13.6791 15.886 13.7214 16.5005 14.0144 16.5554C14.043 16.5617 14.0696 16.5631 14.0928 16.5631C14.1773 16.5631 14.2276 16.5262 14.2822 16.4608C14.2822 16.4608 14.135 16.2245 14.0246 16.0653C13.8781 15.8568 13.7643 15.6045 13.4917 15.6045C13.4856 15.6045 13.4774 15.6045 13.4706 15.6052C13.3807 15.61 13.3255 15.6545 13.3255 15.6545C13.2151 15.5836 13.1122 15.5593 13.0189 15.5593C12.8479 15.5593 12.715 15.6392 12.6489 15.6392H12.6461L12.037 15.5781C11.9416 15.569 11.8667 15.471 11.8394 15.4328C11.8326 15.4224 11.8291 15.4161 11.8291 15.4161C11.8291 15.3994 11.8291 15.3821 11.8278 15.3667C11.8074 14.8586 11.4217 14.6411 11.2847 14.6376C11.2847 14.6376 11.3011 14.5409 11.2636 14.5041L11.1294 14.6702L10.6885 14.4443L11.0026 14.819L10.7362 15.1242C10.7028 15.1589 10.7069 15.2062 10.7205 15.2256L10.8357 15.3292L10.9815 15.2388C10.989 15.2333 11.002 15.2319 11.0183 15.2319C11.0585 15.2319 11.1192 15.2423 11.1737 15.2423C11.233 15.2423 11.2847 15.2291 11.2909 15.1721C11.2725 15.3605 11.1014 15.6879 11.2139 15.9451L11.297 16.139L10.7587 16.0598L10.5066 16.4942C10.4289 16.6388 10.4166 16.7952 10.4916 16.88L10.5857 17.0003C10.5857 17.0003 10.7178 16.8571 10.7478 16.7632L10.7049 16.7153C10.6687 16.675 10.6708 16.6388 10.6926 16.595L10.8507 16.3274L11.4864 16.4803L11.5198 16.422C11.5628 16.349 11.6247 16.3267 11.6929 16.3267C11.7208 16.3267 11.7494 16.3302 11.7794 16.3351C11.8973 16.3587 12.0915 16.3907 12.2857 16.3907C12.499 16.3907 12.7102 16.3518 12.8226 16.2231C13.0529 16.5714 13.5197 16.627 13.4829 16.8036L13.3603 17.4C13.4413 17.3965 13.5197 17.391 13.594 17.3805L13.7105 16.7598C13.7234 16.6923 13.7357 16.6013 13.7357 16.6013C13.6907 16.5547 13.5817 16.456 13.5204 16.3364C13.4379 16.1752 13.4829 16.0911 13.4059 15.8811C13.4086 15.8825 13.4318 15.8339 13.4856 15.8339ZM11.1075 14.9622C11.0762 14.9615 11.0537 14.9344 11.0551 14.9024C11.0579 14.8718 11.083 14.8475 11.1137 14.8503C11.1451 14.8517 11.1675 14.8795 11.1662 14.91C11.1634 14.9406 11.1376 14.9642 11.1075 14.9622Z" fill="white"/>
                                <path d="M10.2387 16.3978C10.2387 16.3978 10.4493 16.3095 10.4684 16.2462L10.4404 16.1746C10.4206 16.128 10.4234 16.0773 10.4615 16.0495L10.6891 15.8889L11.0693 15.9633C11.0693 15.9633 11.0005 15.8757 11.0073 15.7582L10.6449 15.6797L10.3028 15.8924C10.1563 16.0043 10.1454 16.1871 10.1937 16.2956L10.2387 16.3978Z" fill="white"/>
                                <path d="M12.9258 17.4081C12.9939 17.4053 13.0689 17.4039 13.1513 17.4039C13.1513 17.4039 13.3469 16.8207 13.3578 16.8019C13.2481 16.7526 13.0205 16.6296 12.9326 16.5732C12.9905 16.6616 13.1316 16.763 13.1036 16.8409L12.9258 17.4081Z" fill="white"/>
                                <path d="M14.7883 13.9492H9.38281V16.0235C9.38281 16.8715 9.98448 17.4026 10.8723 17.4026C11.6144 17.4026 11.8099 17.4317 12.0859 17.7112C12.276 17.518 12.4334 17.4456 12.7564 17.4185L12.7639 17.3866L12.9342 16.8492C12.9247 16.8374 12.646 16.5142 12.646 16.5142C12.5356 16.5517 12.4429 16.558 12.2869 16.558C12.1268 16.558 11.9462 16.5392 11.7506 16.5017C11.7309 16.4968 11.7125 16.4954 11.6941 16.4954C11.6702 16.4954 11.6682 16.4975 11.6621 16.5093L11.628 16.5663L11.566 16.6706L11.4495 16.6435L10.9309 16.5191L10.8601 16.6386L10.871 16.6511L10.9343 16.7221L10.9064 16.8145C10.8683 16.9354 10.7442 17.0765 10.7067 17.1155L10.5773 17.2573L10.4594 17.1051L10.3708 16.9917C10.2775 16.8854 10.2557 16.7221 10.3081 16.551C10.3068 16.5524 10.3048 16.5531 10.3027 16.5531L10.1562 16.615L10.0901 16.469L10.0438 16.3654C9.96402 16.1833 9.99333 15.9171 10.208 15.7565L10.6257 15.516L11.0229 15.5959C11.0325 15.557 11.0468 15.418 11.0583 15.3826C11.0508 15.3818 11.0434 15.3798 11.0359 15.3798L10.8069 15.4666L10.5861 15.3109C10.5861 15.3109 10.4996 15.2261 10.578 15.1413L10.7919 14.8111L10.2502 14.1174L11.0829 14.4663L11.138 14.3962L11.2505 14.2592L11.3779 14.3829C11.4141 14.4184 11.4345 14.4622 11.4447 14.506C11.6743 14.597 12.0852 14.866 12.1213 15.3033L11.9925 15.3561V15.3596C12.0218 15.395 12.0463 15.4096 12.0539 15.411L12.648 15.4708C12.663 15.4681 12.6821 15.4611 12.7032 15.4548C12.7768 15.4291 12.8879 15.3923 13.0194 15.3923C13.1264 15.3923 13.2299 15.4173 13.3294 15.4646C13.3662 15.4507 13.4112 15.4402 13.463 15.4368L13.4916 15.436C13.8098 15.436 13.9679 15.6786 14.0946 15.8719C14.1157 15.9052 14.1369 15.9373 14.1587 15.9685C14.2697 16.1284 14.4149 16.3627 14.421 16.3724L14.4864 16.4767L14.406 16.5719C14.344 16.6449 14.2513 16.7304 14.0919 16.7304C14.0592 16.7304 14.0231 16.7269 13.9842 16.7193C13.9501 16.713 13.9195 16.7026 13.8895 16.6901C13.8847 16.7221 13.8786 16.7603 13.8725 16.793L13.7682 17.3476C14.3917 17.1913 14.7876 16.7109 14.7876 16.0241L14.7883 13.9492Z" fill="#FFDD2D"/>
                                <path d="M9.38429 13.7827H13.5878C13.3779 13.5617 13.3806 13.2816 13.4344 13.0994C13.3731 13.0696 13.3227 13.0334 13.2777 12.9945C13.1135 13.1182 12.612 13.4908 12.4812 13.5839L12.4533 13.6034L10.8036 13.2989H10.7702C10.7307 13.2989 10.6727 13.2975 10.6094 13.2899C10.5917 13.3657 10.5276 13.4178 10.454 13.4178C10.4458 13.4178 10.4363 13.4171 10.4275 13.415C10.3846 13.4073 10.347 13.3851 10.3219 13.3483C10.2959 13.3121 10.2857 13.269 10.2932 13.2246L10.2994 13.1884C10.129 13.0661 9.9723 12.7929 10.0418 12.5051L10.0486 12.4745L10.0725 12.4571C10.0758 12.4543 10.1045 12.4349 10.1467 12.4099L10.0268 12.3911C9.98183 12.3828 9.95185 12.3403 9.95869 12.2952C9.96617 12.2493 10.0084 12.2166 10.0527 12.2257L10.3382 12.2716L10.3641 11.2455L10.7893 10.7867L11.0544 11.3561L10.7743 12.3431L11.0264 12.3834C11.0707 12.3904 11.1014 12.4328 11.0946 12.4794C11.0877 12.5204 11.0537 12.5489 11.0135 12.5489C11.0094 12.5489 11.0046 12.5489 11.0005 12.5482L10.7954 12.5141C10.7981 12.5204 10.8022 12.5239 10.805 12.5308C10.8268 12.5767 10.8751 12.6101 10.9038 12.624L12.1616 12.6441C12.2148 12.5913 12.3469 12.4592 12.4825 12.3195C12.1732 12.1999 12.0608 11.9274 12.0417 11.7467C11.8686 11.6716 11.7494 11.5591 11.6833 11.4124C11.6028 11.2309 11.6315 11.0495 11.6526 10.9612C11.485 10.8987 11.3085 10.7847 11.1286 10.6025H9.23438C9.31545 10.825 9.38429 11.0662 9.38429 11.306V13.7827Z" fill="#FFDD2D"/>
                                <path d="M11.1134 14.8498C11.0827 14.847 11.0568 14.8714 11.0548 14.902C11.0528 14.9339 11.0759 14.961 11.1073 14.9617C11.1373 14.9645 11.1638 14.9409 11.1665 14.9096C11.1665 14.879 11.1447 14.8506 11.1134 14.8498Z" fill="black"/>
                                <path d="M14.7803 18.6114L14.4689 18.4898L14.5547 18.1617L14.6495 17.8037C14.6495 17.8037 14.0976 18.1088 13.3201 18.3382C13.0993 18.4029 12.9324 18.4321 12.9324 18.4321V18.6754C12.9324 18.6754 12.5167 18.7491 12.0963 18.7491H12.0915H12.0854H12.0772H12.0724C11.652 18.7491 11.2364 18.6754 11.2364 18.6754V18.4321C11.2364 18.4321 11.0688 18.4029 10.8487 18.3382C10.0712 18.1088 9.51997 17.8037 9.51997 17.8037L9.61331 18.1617L9.70123 18.4898L9.38913 18.6114L9.04297 18.7435C9.44023 18.9388 9.99013 19.2238 10.4937 19.3642L10.3751 19.6951C10.3751 19.6951 11.0136 19.9919 12.0772 19.9947V19.9954H12.0806H12.0854H12.0895H12.0922V19.9947C13.1572 19.9919 13.795 19.6951 13.795 19.6951L13.6757 19.3642C14.1793 19.2238 14.7305 18.9388 15.1258 18.7435L14.7803 18.6114ZM9.4123 18.7657L9.92471 18.5919L9.77345 18.088C9.99898 18.2187 10.5052 18.4147 10.7982 18.5057L10.5509 19.1988C10.0985 19.0716 9.72165 18.9235 9.4123 18.7657ZM12.0854 19.8209C11.4906 19.8209 10.8112 19.6812 10.6115 19.6089L10.9155 18.7699C11.1676 18.845 11.6922 18.9249 12.0731 18.9221H12.0738H12.0854H12.0956H12.097C12.4779 18.9249 13.0012 18.845 13.2546 18.7699L13.5579 19.6089C13.3582 19.6819 12.6795 19.8209 12.0854 19.8209ZM13.6185 19.1988L13.3719 18.5057C13.6656 18.4147 14.1704 18.2187 14.3966 18.088L14.2461 18.5919L14.7578 18.7657C14.4477 18.9235 14.073 19.0716 13.6185 19.1988Z" fill="black"/>
                                <path d="M12.0874 5.51551C12.7211 5.51551 13.2281 5.72959 13.5081 5.95828C13.5081 5.95828 13.5912 5.44739 13.8754 4.99626L13.365 5.05534L13.0979 4.4763L12.5848 4.74598L12.0874 4.24414L11.5913 4.74598L11.0776 4.4763L10.8111 5.05534L10.3008 4.99626C10.5849 5.44739 10.6681 5.95828 10.6681 5.95828C10.9488 5.72959 11.4544 5.51551 12.0874 5.51551ZM10.788 5.2583L10.9297 5.2736L10.991 5.14222L11.1696 4.75295L11.5007 4.92743L11.6288 4.99416L11.731 4.8913L12.0881 4.52984L12.4458 4.8913L12.548 4.99416L12.6761 4.92743L13.0052 4.75295L13.1858 5.14222L13.2458 5.2736L13.3875 5.2583L13.5224 5.24161C13.4604 5.38414 13.4147 5.51898 13.382 5.63088C13.025 5.42792 12.5603 5.31252 12.0867 5.31252C11.6152 5.31252 11.1511 5.42792 10.7928 5.63088C10.7594 5.51898 10.7144 5.38342 10.6524 5.24161L10.788 5.2583Z" fill="black"/>
                                <path d="M19.5202 12.295C20.3399 12.295 20.6138 11.4442 20.6254 11.408L20.7167 11.1085L20.4094 11.1182H20.4081C20.2997 11.1182 19.3956 11.0938 18.7543 10.2625L18.6937 10.1853C18.2746 9.64173 17.8774 9.12526 17.1674 8.88961C17.1878 8.87081 17.2171 8.8472 17.2573 8.8208C17.6341 8.56776 17.8535 8.26051 17.9087 7.90393C17.9891 7.36726 17.6539 6.93979 17.6389 6.92238L17.4106 6.63462L17.2682 6.97592C17.2587 6.99747 17.0188 7.54384 16.5146 7.54384H16.4771C16.4424 7.54174 16.4097 7.54033 16.377 7.53758C16.3947 7.29359 16.3511 6.91613 16.0159 6.56232C15.6131 6.1362 15.1185 6.07227 14.8595 6.07227C14.7212 6.07227 14.6292 6.08964 14.6197 6.09103L14.2749 6.16054L14.4875 6.44624C14.6544 6.6666 14.8057 7.07324 14.6265 7.28595C14.5692 7.35335 14.4514 7.40829 14.3383 7.46319C14.1059 7.57234 13.7891 7.72387 13.7891 8.1104C13.7891 8.36061 13.9792 8.62198 14.324 8.84441C15.3447 9.49922 15.9743 10.1825 16.2461 10.9368C16.6666 12.0969 16.118 12.7586 15.5852 13.1069L15.346 13.264L15.5552 13.46C15.5832 13.4851 15.8394 13.7152 16.2175 13.7485C16.2891 13.7534 16.3579 13.7575 16.4219 13.7575C16.6645 13.7575 16.871 13.7186 17.0386 13.6665C16.9923 13.7492 16.9357 13.8333 16.8642 13.9181C16.5596 14.2782 16.1849 14.4422 15.6458 14.4506L15.4455 14.4541L15.4299 14.6591C15.4278 14.7001 15.4128 15.0804 15.7658 15.4036C15.8196 15.4537 15.885 15.4946 15.9532 15.5287C15.714 15.7484 15.4707 16.1307 15.4237 16.7862C15.3842 17.3332 15.2561 17.5355 15.2547 17.5376L15.0333 17.8824L15.4333 17.888C16.0942 17.888 16.6005 17.7017 16.9514 17.3332C17.1585 17.115 17.2771 16.8689 17.3473 16.6506C17.4624 16.7507 17.611 16.8383 17.8045 16.8849C17.8781 16.9023 17.9585 16.912 18.045 16.912C18.2317 16.912 18.3877 16.8717 18.4055 16.8675L18.661 16.798L18.5479 16.5547C18.5397 16.5353 18.3264 16.0473 18.5561 15.3508C18.6549 15.0498 18.7053 14.7801 18.7298 14.5701C18.8906 14.6556 19.1059 14.7266 19.3846 14.7272C20.0169 14.7272 20.2957 14.2455 20.3086 14.2254L20.4333 14.0043L20.2023 13.907C19.4487 13.5879 19.2818 12.7308 19.2484 12.2665C19.3165 12.2797 19.3941 12.2922 19.4821 12.295H19.5202ZM20.1178 14.1121C20.1178 14.1121 19.897 14.5034 19.3908 14.5034H19.3846C18.7768 14.5 18.5315 14.1218 18.5315 14.1218C18.5315 14.1218 18.567 14.614 18.3475 15.2778C18.0839 16.0779 18.3496 16.65 18.3496 16.65C18.3496 16.65 18.2079 16.6889 18.0443 16.6889C17.9817 16.6889 17.9162 16.6826 17.8549 16.6659C17.3473 16.5429 17.2206 16.0716 17.2206 16.0716C17.2206 16.0716 17.2675 17.6642 15.4476 17.6642H15.4333C15.4333 17.6642 15.5934 17.4417 15.6411 16.8015C15.7276 15.6198 16.5119 15.4578 16.5119 15.4578C16.5119 15.4578 16.0935 15.4043 15.9123 15.2382C15.6288 14.9761 15.6486 14.673 15.6486 14.673C16.2891 14.664 16.7082 14.4415 17.0277 14.0641C17.3739 13.6554 17.4311 13.2154 17.4311 13.2154C17.4311 13.2154 17.087 13.5337 16.4212 13.5337C16.3627 13.5337 16.3 13.5309 16.236 13.5247C15.9211 13.499 15.7031 13.2946 15.7031 13.2946C16.3961 12.8414 16.8825 12.0503 16.4512 10.8589C16.1058 9.90447 15.2759 9.19125 14.4405 8.65392C14.1625 8.47672 14.0078 8.27996 14.0078 8.1104C14.0078 7.71134 14.5638 7.69885 14.792 7.43053C15.0551 7.11913 14.8902 6.61375 14.6619 6.31C14.6619 6.31 14.7389 6.29399 14.8602 6.29399C15.1007 6.29399 15.5171 6.35585 15.8591 6.71735C16.3136 7.19697 16.1249 7.71902 16.1249 7.71902L16.2468 7.74335C16.3197 7.75932 16.392 7.76211 16.4669 7.76556C16.4833 7.76556 16.4996 7.76628 16.516 7.76628C17.1762 7.76628 17.4713 7.06212 17.4713 7.06212C17.4713 7.06212 18.1731 7.94283 17.1401 8.63241C16.9623 8.75058 16.884 8.85973 16.9044 8.97649L16.9207 9.05294L16.9943 9.06616C17.7432 9.27331 18.122 9.80021 18.5847 10.3994C19.2872 11.3107 20.2813 11.3399 20.404 11.3399H20.4169C20.4169 11.3399 20.19 12.0705 19.5216 12.0705C19.5107 12.0705 19.5011 12.0705 19.4896 12.0698C19.1822 12.0587 19.0248 11.9384 19.0248 11.9384C19.0248 11.9384 18.9042 13.5977 20.1178 14.1121Z" fill="black"/>
                                <path d="M18.0804 8.98081C18.3864 9.1469 18.5642 9.36937 18.7203 9.56678C18.8736 9.75933 19.0194 9.94494 19.2469 10.0221C19.328 10.0506 19.4139 10.0638 19.5011 10.0638C19.8432 10.0638 20.1866 9.85038 20.3168 9.55493L20.4476 9.25884L20.1307 9.23935C20.1157 9.2387 19.7083 9.20111 19.2545 8.72777C19.0677 8.53381 18.8422 8.43164 18.5989 8.43164C18.3019 8.43164 18.0818 8.58317 18.0573 8.59845L17.7656 8.8077L18.0804 8.98081ZM18.5997 8.65545C18.7523 8.65545 18.9301 8.70829 19.0984 8.88556C19.6265 9.4326 20.1178 9.4632 20.1178 9.4632C20.0285 9.66481 19.7696 9.84201 19.5018 9.84201C19.4398 9.84201 19.3778 9.83231 19.3158 9.81076C18.9526 9.68564 18.8225 9.12955 18.184 8.78336C18.184 8.78336 18.3625 8.65545 18.5997 8.65545Z" fill="black"/>
                                <path d="M18.2261 11.9347V11.9458C18.0422 10.4319 16.9642 9.33844 15.765 8.67317C15.6539 8.61272 15.5517 8.56129 15.4522 8.51193C15.8174 8.56962 16.4054 8.57658 16.8593 8.1748C16.8593 8.1748 16.1649 8.69613 14.7422 8.22275C15.136 8.48343 15.9012 8.85116 16.5997 9.44687C18.3461 11.0123 17.0964 12.5395 17.0964 12.5395C17.7239 11.8714 17.7498 11.1555 17.5651 10.5709C17.8957 11.1318 18.1069 11.8131 18.0742 12.6528C18.0258 13.856 17.3778 14.8966 16.6957 15.7329C16.368 16.1388 16.2944 16.6372 16.2944 16.6372C16.2944 16.6372 16.4266 16.1972 16.8061 15.7447C17.5373 14.8716 18.1621 13.9645 18.2438 12.6576C18.3195 12.8947 18.6309 13.5543 19.1249 13.8025C19.1262 13.8032 18.5055 13.4216 18.2261 11.9347Z" fill="black"/>
                                <path d="M8.91718 17.5367C8.91647 17.5346 8.78976 17.3323 8.74889 16.7853C8.70114 16.1297 8.45859 15.7474 8.21875 15.5278C8.28825 15.4944 8.3523 15.4534 8.40611 15.4026C8.75841 15.0794 8.74342 14.6992 8.74138 14.6582L8.72777 14.4531L8.52605 14.4496C7.98843 14.4406 7.61299 14.2765 7.30841 13.9171C7.23756 13.8324 7.18029 13.7482 7.13395 13.6655C7.3016 13.7176 7.5067 13.7566 7.74993 13.7566C7.81535 13.7566 7.88281 13.7524 7.95436 13.7476C8.33251 13.7142 8.58875 13.4848 8.61735 13.4591L8.82655 13.2631L8.58738 13.1059C8.0525 12.757 7.506 12.0953 7.92573 10.9358C8.19762 10.1816 8.82655 9.49825 9.84861 8.84344C10.1934 8.62101 10.3822 8.35964 10.3822 8.10939C10.3822 7.72294 10.066 7.57069 9.83365 7.46226C9.72056 7.40732 9.60267 7.35242 9.5454 7.28499C9.36554 7.07297 9.51747 6.66562 9.68374 6.44526L9.8977 6.15956L9.55157 6.09005C9.54134 6.08869 9.45071 6.07129 9.31169 6.07129C9.05277 6.07129 8.55945 6.13526 8.15605 6.56137C7.82014 6.91587 7.77585 7.29335 7.79288 7.53661C7.76016 7.5394 7.7275 7.54081 7.6934 7.54288H7.65662C7.15102 7.54288 6.91185 6.9965 6.90233 6.97494L6.75989 6.63364L6.52957 6.92144C6.51663 6.93881 6.18002 7.36701 6.2618 7.90293C6.31632 8.25954 6.53571 8.56679 6.91252 8.81983C6.95342 8.84623 6.98203 8.86985 7.00248 8.88864C6.29312 9.12426 5.89659 9.64145 5.4775 10.185L5.41688 10.2622C4.77639 11.0935 3.87014 11.1179 3.7618 11.1179L3.45312 11.1082L3.54714 11.4078C3.55804 11.4439 3.83128 12.2947 4.65169 12.2947L4.69119 12.2934C4.77773 12.2906 4.85542 12.2788 4.92493 12.2649C4.89083 12.7285 4.72391 13.5856 3.96959 13.9053L3.7393 14.0027L3.864 14.2237C3.87627 14.2438 4.15565 14.7256 4.78933 14.7256C5.06595 14.7249 5.28125 14.654 5.44276 14.5685C5.46731 14.7784 5.5177 15.0481 5.61651 15.3491C5.84613 16.0456 5.63221 16.5336 5.62403 16.5531L5.51093 16.7964L5.7671 16.8659C5.78413 16.87 5.94156 16.9104 6.12755 16.9104C6.21476 16.9104 6.2952 16.9006 6.36742 16.8833C6.56159 16.8367 6.71151 16.7491 6.82531 16.649C6.89481 16.8673 7.01408 17.1133 7.22049 17.3316C7.57212 17.7 8.07769 17.8863 8.73866 17.8863L9.13931 17.8807L8.91718 17.5367ZM8.72364 17.6639C6.90367 17.6639 6.95 16.0713 6.95 16.0713C6.95 16.0713 6.82326 16.5426 6.31562 16.6657C6.25496 16.6823 6.19025 16.6886 6.12691 16.6886C5.96335 16.6886 5.82229 16.6497 5.82229 16.6497C5.82229 16.6497 6.08671 16.0776 5.82299 15.2775C5.60495 14.6136 5.64035 14.1215 5.64035 14.1215C5.64035 14.1215 5.39575 14.4997 4.78728 14.5032H4.78115C4.27488 14.5032 4.05408 14.1118 4.05408 14.1118C5.26696 13.5981 5.14773 11.9395 5.14773 11.9395C5.14773 11.9395 4.99034 12.0591 4.68234 12.0709C4.67144 12.0716 4.66121 12.0716 4.65031 12.0716C3.98119 12.0716 3.75496 11.341 3.75496 11.341H3.76858C3.89193 11.341 4.88472 11.3118 5.58724 10.4005C6.04989 9.80134 6.42942 9.27513 7.17694 9.06726L7.25188 9.05407L7.2682 8.97762C7.28866 8.86086 7.21097 8.75171 7.03316 8.6335C6.00013 7.94324 6.70198 7.06325 6.70198 7.06325C6.70198 7.06325 6.99564 7.76669 7.65729 7.76669C7.67362 7.76669 7.68864 7.76603 7.70567 7.76603C7.77994 7.76183 7.85354 7.75905 7.92573 7.74307L8.04771 7.71874C8.04771 7.71874 7.85897 7.19669 8.31414 6.71705C8.65621 6.35491 9.07256 6.29373 9.31236 6.29373C9.43434 6.29373 9.50999 6.30974 9.50999 6.30974C9.28239 6.6142 9.11752 7.11887 9.38053 7.43025C9.6081 7.69791 10.1634 7.7111 10.1634 8.11008C10.1634 8.27903 10.0087 8.47644 9.73075 8.65368C8.89468 9.191 8.06474 9.90419 7.71995 10.8586C7.28933 12.0501 7.77518 12.8404 8.46952 13.2943C8.46952 13.2943 8.25144 13.4987 7.93599 13.5244C7.87191 13.5307 7.80992 13.5334 7.74993 13.5334C7.0849 13.5334 6.74081 13.2151 6.74081 13.2151C6.74081 13.2151 6.79805 13.6551 7.14213 14.0638C7.46378 14.4413 7.88281 14.6637 8.52333 14.6727C8.52333 14.6727 8.54379 14.9758 8.26032 15.2379C8.07839 15.4033 7.66 15.4575 7.66 15.4575C7.66 15.4575 8.44497 15.6195 8.53081 16.8012C8.57785 17.4414 8.73658 17.6639 8.73658 17.6639H8.72364Z" fill="black"/>
                                <path d="M4.67164 10.065C4.75952 10.065 4.84539 10.0518 4.9265 10.0233C5.15541 9.94616 5.30056 9.76056 5.45386 9.56804C5.61058 9.37063 5.78705 9.14819 6.09301 8.98204L6.40779 8.80965L6.11551 8.6004C6.09097 8.58443 5.87155 8.43359 5.57514 8.43359C5.33121 8.43359 5.10502 8.5351 4.91896 8.72973C4.4652 9.20241 4.05841 9.24065 4.04339 9.24134L3.72656 9.2601L3.85669 9.55688C3.98753 9.85095 4.33024 10.065 4.67164 10.065ZM5.07504 8.88683C5.24403 8.70955 5.42184 8.65675 5.57514 8.65675C5.81089 8.65675 5.98947 8.78463 5.98947 8.78463C5.35166 9.1315 5.22083 9.68689 4.85629 9.81202C4.79634 9.83357 4.73364 9.84331 4.67164 9.84331C4.40384 9.84331 4.14492 9.66676 4.05633 9.46446C4.05633 9.46377 4.54694 9.43317 5.07504 8.88683Z" fill="black"/>
                                <path d="M6.10218 12.6538C6.06808 11.814 6.27932 11.1328 6.61046 10.5719C6.42581 11.1564 6.45103 11.8725 7.07928 12.5405C7.07928 12.5405 5.82962 11.0133 7.5767 9.44788C8.2758 8.85214 9.04032 8.48441 9.43346 8.22373C8.01145 8.69714 7.31711 8.17578 7.31711 8.17578C7.77087 8.57755 8.35895 8.57064 8.72416 8.51222C8.62535 8.56158 8.52181 8.61301 8.41207 8.67352C7.21149 9.33873 6.1342 10.4321 5.94955 11.9461V11.9343C5.67085 13.4212 5.05078 13.8028 5.05078 13.8028C5.54414 13.5546 5.85483 12.8957 5.93047 12.6579C6.01293 13.9648 6.63772 14.8719 7.36888 15.745C7.74841 16.1975 7.88196 16.6375 7.88196 16.6375C7.88196 16.6375 7.80769 16.1391 7.47856 15.7332C6.79786 14.8983 6.14986 13.857 6.10218 12.6538Z" fill="black"/>
                                <path d="M11.6758 9.58984V9.89018C11.7773 9.76433 11.9736 9.79008 11.9736 9.79008V10.2231C11.9736 10.2231 11.9668 10.4358 11.8925 10.5283H12.1051H12.317C12.2441 10.4366 12.2366 10.2231 12.2366 10.2231V9.79008C12.2366 9.79008 12.4328 9.76433 12.5337 9.89018V9.58984H12.1051H11.6758Z" fill="black"/>
                                <path d="M11.4907 7.80878C11.6263 7.91866 11.7046 7.93669 11.7074 7.93879L11.7605 7.96382V7.6809L11.2617 7.4668C11.2617 7.46749 11.2665 7.63085 11.4907 7.80878Z" fill="black"/>
                                <path d="M12.6793 7.80878C12.9049 7.63085 12.9089 7.4668 12.9089 7.4668L12.4102 7.6809V7.96382L12.4626 7.93879C12.4661 7.93669 12.5437 7.91866 12.6793 7.80878Z" fill="black"/>
                                <path d="M13.5762 6.65744C13.5762 6.22858 12.8682 5.84277 12.0866 5.84277H12.086H12.0839H12.0819C11.3003 5.84277 10.5924 6.22858 10.5924 6.65744L10.608 6.76312L10.9201 8.59059L10.6067 8.77619L9.79584 9.2593H9.79855C9.79855 9.2593 9.61595 9.35455 9.53145 9.41362C9.22277 9.63258 9.15736 9.95163 9.33657 10.0837C9.38087 9.82376 9.58252 9.55124 9.96003 9.55124C10.2319 9.55124 10.439 9.69447 10.6067 9.90926C10.6496 9.96347 10.6905 10.0211 10.7286 10.0837C10.7757 10.1623 10.8227 10.2311 10.8697 10.2978H8.78125C8.93455 10.6127 9.08034 10.9464 9.08034 11.3085V16.0242C9.08034 17.1656 9.94095 17.7106 10.8717 17.7106C11.5913 17.7106 11.688 17.6772 12.0853 18.0804C12.4805 17.6765 12.5773 17.7106 13.2974 17.7106C14.2289 17.7106 15.0881 17.1656 15.0881 16.0242V11.3085C15.0881 10.9464 15.234 10.6127 15.3879 10.2978H13.2989C13.3452 10.2318 13.3922 10.1623 13.4392 10.0837C13.478 10.0211 13.5182 9.96347 13.5605 9.90926C13.7295 9.69374 13.9359 9.55124 14.2078 9.55124C14.5853 9.55124 14.7863 9.82303 14.8313 10.0837C15.0105 9.95163 14.9458 9.63258 14.635 9.41362C14.5519 9.35455 14.3693 9.2593 14.3693 9.2593H14.372L13.5612 8.77619L13.2491 8.59059L13.5612 6.76312L13.5762 6.65744ZM10.8997 6.87016L11.9967 7.24971V9.00768L11.1893 8.57324L10.8997 6.87016ZM11.1266 10.6044C11.3065 10.7872 11.4829 10.9005 11.6506 10.9631C11.6288 11.0513 11.6001 11.2334 11.6812 11.4149C11.7473 11.5608 11.8673 11.6735 12.0396 11.7485C12.0587 11.9293 12.1705 12.2011 12.4805 12.3213C12.3449 12.461 12.2127 12.5924 12.1589 12.6459L10.9017 12.6258C10.8731 12.6112 10.8247 12.5785 10.8029 12.5319C10.8002 12.5257 10.7961 12.5222 10.794 12.5152L10.9992 12.5493C11.0039 12.55 11.008 12.55 11.0121 12.55C11.0516 12.55 11.0864 12.5222 11.0932 12.4805C11.1 12.4339 11.0693 12.3915 11.025 12.3846L10.7729 12.3443L11.053 11.3579L10.7879 10.7886L10.3628 11.2473L10.3368 12.2734L10.0513 12.2275C10.007 12.2184 9.96479 12.2518 9.95732 12.297C9.95051 12.3422 9.98045 12.3846 10.0254 12.3929L10.1454 12.4117C10.1024 12.4367 10.0745 12.4562 10.0711 12.459L10.0466 12.4763L10.0398 12.5069C9.97026 12.7947 10.1276 13.0679 10.2973 13.1902L10.2912 13.2264C10.2844 13.2709 10.2939 13.314 10.3198 13.3501C10.3443 13.387 10.3825 13.4092 10.4248 13.4168C10.4336 13.4182 10.4431 13.4189 10.4513 13.4189C10.5249 13.4189 10.589 13.3668 10.6073 13.291C10.6707 13.2987 10.7286 13.3001 10.7681 13.3001H10.8016L12.4512 13.6038L12.4791 13.5851C12.6106 13.4912 13.1115 13.1186 13.2757 12.9956C13.3206 13.0352 13.371 13.0713 13.4324 13.1013C13.3792 13.2834 13.3758 13.5635 13.5864 13.7846H9.38221V11.3092C9.38221 11.0694 9.31337 10.8282 9.2323 10.6058H11.1266V10.6044ZM13.1653 12.8691C12.9984 12.9942 12.5691 13.314 12.4137 13.4252L10.9147 13.1506C10.9181 13.1367 10.9214 13.1235 10.9249 13.1096C10.9446 13.0303 10.9644 12.9219 10.9658 12.7947L12.2257 12.8155L12.2495 12.7906C12.2686 12.7711 12.6679 12.3776 12.8716 12.151C12.92 12.2129 12.9806 12.272 13.0597 12.3241C13.0324 12.4743 13.044 12.6883 13.1653 12.8691ZM10.6557 12.6042C10.6912 12.68 10.7552 12.7308 10.7995 12.7592C10.7981 12.8301 10.7913 12.9407 10.7729 13.038C10.7688 13.0596 10.7634 13.0797 10.7572 13.0999C10.7538 13.1124 10.7505 13.1228 10.7477 13.1311C10.6816 13.1311 10.5515 13.1228 10.4452 13.0832C10.3273 13.0387 10.1515 12.8183 10.1924 12.5757C10.2435 12.5438 10.3614 12.4763 10.4717 12.4763C10.5569 12.4757 10.6149 12.5166 10.6557 12.6042ZM10.4997 12.2991L10.5249 11.3141L10.7416 11.0798L10.8779 11.3704L10.6094 12.3157L10.4997 12.2991ZM13.1517 17.4055C13.0699 17.4055 12.9943 17.4069 12.9261 17.4096L13.1046 16.8431C13.1326 16.7645 12.9915 16.6638 12.9336 16.5755C13.0215 16.6318 13.2491 16.7548 13.3588 16.8042C13.3472 16.8222 13.1517 17.4055 13.1517 17.4055ZM13.7118 16.7618L13.5953 17.3818C13.521 17.3922 13.4419 17.3978 13.3608 17.4013L13.4835 16.8049C13.5203 16.6276 13.0535 16.5727 12.8232 16.2244C12.7108 16.3538 12.4989 16.392 12.2863 16.392C12.0921 16.392 11.8979 16.36 11.78 16.3364C11.75 16.3315 11.7214 16.328 11.6935 16.328C11.6253 16.328 11.5633 16.3496 11.5204 16.4233L11.4863 16.4817L10.8506 16.3287L10.6925 16.5956C10.67 16.6387 10.6687 16.6756 10.7048 16.7159L10.7477 16.7639C10.7184 16.8584 10.5862 17.0009 10.5862 17.0009L10.4915 16.8807C10.4166 16.7951 10.4288 16.6394 10.5072 16.4948L10.7593 16.0604L11.2976 16.1396L11.2138 15.945C11.1014 15.6878 11.2724 15.3604 11.2908 15.172C11.2847 15.229 11.2335 15.2415 11.1736 15.2415C11.1191 15.2415 11.0584 15.2311 11.0182 15.2311C11.0026 15.2311 10.9889 15.2325 10.9814 15.238L10.8356 15.3284L10.7205 15.2248C10.7068 15.2047 10.7021 15.1581 10.7362 15.1234L11.0026 14.8189L10.6878 14.4442L11.1286 14.6702L11.2629 14.504C11.2996 14.5408 11.284 14.6374 11.284 14.6374C11.4216 14.6409 11.8073 14.8585 11.8277 15.3659C11.8291 15.3813 11.8291 15.3986 11.8291 15.4153C11.8291 15.4153 11.8325 15.4216 11.8393 15.432C11.8665 15.4702 11.9415 15.5682 12.0369 15.5773L12.6461 15.6385H12.6488C12.7156 15.6385 12.8484 15.5585 13.0188 15.5585C13.1115 15.5585 13.215 15.5828 13.3254 15.6537C13.3254 15.6537 13.3806 15.6093 13.4706 15.6044C13.4774 15.6037 13.4848 15.6037 13.4917 15.6037C13.7649 15.6037 13.878 15.8553 14.0245 16.0646C14.1349 16.2237 14.2821 16.4601 14.2821 16.4601C14.2276 16.5261 14.1771 16.5623 14.0926 16.5623C14.0695 16.5623 14.0429 16.5602 14.0143 16.5546C13.7213 16.4997 13.679 15.8852 13.5121 15.8366C13.5033 15.8338 13.4937 15.8331 13.4855 15.8331C13.4317 15.8331 13.4079 15.8817 13.4079 15.8817C13.4842 16.091 13.4399 16.1758 13.5217 16.3371C13.583 16.4566 13.692 16.5553 13.737 16.6019C13.737 16.6033 13.7247 16.6936 13.7118 16.7618ZM10.4404 16.1751L10.4683 16.2467C10.4499 16.3092 10.2387 16.3982 10.2387 16.3982L10.1931 16.2968C10.1447 16.1883 10.1549 16.0055 10.3021 15.8936L10.6441 15.6808L11.0066 15.7594C10.9998 15.8769 11.0686 15.9645 11.0686 15.9645L10.6884 15.8901L10.4608 16.0507C10.4227 16.0778 10.42 16.1285 10.4404 16.1751ZM13.769 17.3477L13.8733 16.793C13.8787 16.7604 13.8855 16.7221 13.8903 16.6902C13.9196 16.7027 13.9509 16.7131 13.985 16.7194C14.0238 16.727 14.0599 16.7305 14.0926 16.7305C14.2521 16.7305 14.3448 16.645 14.4068 16.572L14.4872 16.4767L14.4218 16.3725C14.4156 16.3621 14.2712 16.1285 14.1594 15.9686C14.1376 15.9374 14.1165 15.9061 14.0954 15.872C13.9686 15.6788 13.8099 15.4362 13.4917 15.4362L13.463 15.4369C13.4106 15.4403 13.3656 15.4508 13.3295 15.4647C13.2293 15.4167 13.1264 15.3924 13.0195 15.3924C12.8879 15.3924 12.7769 15.4292 12.7033 15.455C12.6822 15.4612 12.6631 15.4681 12.6481 15.4709L12.0532 15.4111C12.0458 15.4098 12.0212 15.3952 11.992 15.359V15.3562L12.1207 15.3034C12.0846 14.8662 11.673 14.5971 11.4434 14.5061C11.4332 14.4623 11.4128 14.4185 11.3766 14.3831L11.2485 14.2593L11.1361 14.397L11.0809 14.4672L10.2483 14.1182L10.79 14.8119L10.576 15.1421C10.4977 15.2269 10.5842 15.3117 10.5842 15.3117L10.8049 15.4667L11.0339 15.3799C11.0421 15.3799 11.0489 15.382 11.0564 15.3826C11.0455 15.4181 11.0312 15.5571 11.0217 15.5961L10.6244 15.5161L10.2067 15.7566C9.99205 15.9172 9.96275 16.1834 10.0425 16.3655L10.0888 16.4691L10.1549 16.6151L10.3007 16.5532C10.3028 16.5525 10.3048 16.5519 10.3062 16.5504C10.2537 16.7215 10.2748 16.8841 10.3689 16.9912L10.4574 17.1052L10.5753 17.2574L10.7048 17.1156C10.7429 17.0767 10.8663 16.9356 10.9044 16.8146L10.9324 16.7221L10.869 16.6512L10.8588 16.6387L10.9296 16.5192L11.4482 16.6436L11.5647 16.6707L11.6267 16.5664L11.6608 16.5094C11.6669 16.4976 11.669 16.4955 11.6928 16.4955C11.7112 16.4955 11.7296 16.4976 11.7494 16.5018C11.9449 16.5393 12.1255 16.5581 12.2856 16.5581C12.441 16.5581 12.5336 16.5519 12.6447 16.5143C12.6447 16.5143 12.9234 16.8369 12.9329 16.8494L12.7626 17.386L12.7551 17.4186C12.4321 17.4451 12.2747 17.5174 12.0846 17.7113C11.8086 17.4319 11.6131 17.4027 10.871 17.4027C9.98317 17.4027 9.3815 16.8716 9.3815 16.0235V13.95H14.7863L14.7877 16.0235C14.7884 16.7117 14.3925 17.1913 13.769 17.3477ZM14.9376 10.6044C14.8551 10.8268 14.7863 11.068 14.7863 11.3079L14.787 12.8552C14.4702 12.801 14.4327 12.4527 14.4313 12.4374L14.4252 12.3665L14.3571 12.3602C14.2194 12.347 14.1281 12.2873 14.0511 12.2108C13.8958 12.0523 13.8951 11.7951 13.8958 11.793C13.8937 11.8062 13.7247 12.0474 13.9209 12.3109C14.0034 12.4221 14.1226 12.4902 14.2773 12.5173C14.3134 12.7106 14.4545 12.9831 14.787 13.0248V13.7825H13.8521C13.4208 13.5378 13.6034 13.1068 13.6123 13.0888L13.6491 13.0067L13.5666 12.9747C13.0999 12.7982 13.228 12.3227 13.2348 12.3026L13.2539 12.2331L13.1905 12.2025C12.8048 12.0203 12.8573 11.5289 12.8621 11.5087C12.7435 11.6067 12.7006 11.8069 12.7823 12.003C12.7381 12.0544 12.6788 12.117 12.614 12.1851C12.2148 12.0815 12.2025 11.7068 12.2025 11.6895L12.2018 11.6317L12.1493 11.6109C11.9933 11.5518 11.8863 11.4635 11.8339 11.3447C11.7746 11.2133 11.7957 11.0757 11.812 11.0096C11.8577 11.0201 11.9033 11.0277 11.947 11.0311C11.992 11.0361 12.0383 11.0388 12.0846 11.0388H12.0873H12.0907C12.1371 11.0388 12.1827 11.0361 12.2277 11.0311C12.4764 11.0062 12.7551 10.897 13.0453 10.6037H14.9376V10.6044ZM13.4808 9.04031L13.8501 9.2593H13.8556L13.9482 9.31424C13.7397 9.37331 13.5802 9.47967 13.4467 9.61936C13.4419 9.62356 13.4372 9.62913 13.4324 9.63399C13.4017 9.66734 13.371 9.70348 13.3424 9.74035C13.337 9.74727 13.3315 9.75491 13.3254 9.76259C13.2968 9.80011 13.2702 9.83835 13.2443 9.87866C13.2402 9.88561 13.2354 9.89256 13.2307 9.8988C13.2 9.94537 13.1707 9.99545 13.1414 10.0469C12.8784 10.5091 12.4587 10.7851 12.0853 10.7858C11.7126 10.7851 11.2929 10.5091 11.0298 10.0469C11.0012 9.99683 10.9726 9.94816 10.9419 9.90093C10.9358 9.89188 10.9303 9.88282 10.9249 9.87518C10.899 9.83694 10.8731 9.79942 10.8465 9.76396C10.8397 9.75426 10.8336 9.74658 10.8267 9.73825C10.7981 9.7028 10.7688 9.66734 10.7395 9.63468C10.7334 9.62979 10.7293 9.62356 10.7232 9.61798C10.589 9.47826 10.4302 9.37259 10.221 9.31424L10.315 9.2593H10.3191L10.6884 9.04031L11.068 8.8186L12.0819 9.38164L12.0839 9.37957L12.0866 9.38164L13.1006 8.8186L13.4808 9.04031ZM12.9806 8.57389L12.1725 9.00837V7.24971L13.2688 6.87016L12.9806 8.57389ZM12.0846 7.05646L10.8826 6.57195C10.9848 6.32518 11.4563 6.11525 12.0846 6.11457C12.7135 6.11525 13.1851 6.32518 13.2865 6.57195L12.0846 7.05646Z" fill="black"/>
                            </g>
                            <defs>
                                <clipPath id="clip0_3646_69506">
                                    <rect width="18.15" height="16.5" fill="white" transform="translate(3 3.75)"/>
                                </clipPath>
                            </defs>
                        </svg>
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.375" y="0.375" width="23.25" height="23.25" rx="11.625" fill="white"/>
                            <g clip-path="url(#clip0_3646_69543)">
                                <path d="M18.3906 7.06445C18.7757 7.56106 19.0966 8.10571 19.3694 8.68241L11.9565 14.145L8.84375 12.1907V9.85183L11.9405 11.7902L18.3906 7.06445Z" fill="#21A038"/>
                                <path d="M5.68587 12.0298C5.68587 11.9177 5.68587 11.8215 5.70192 11.7094L3.82464 11.6133C3.82464 11.7414 3.80859 11.8856 3.80859 12.0138C3.80859 14.2565 4.72317 16.291 6.19932 17.7647L7.53106 16.4351C6.39186 15.3138 5.68587 13.7599 5.68587 12.0298Z" fill="url(#paint0_linear_3646_69543)"/>
                                <path d="M11.9395 5.7815C12.0518 5.7815 12.1481 5.7815 12.2604 5.79752L12.3566 3.92325C12.2283 3.92325 12.0839 3.90723 11.9555 3.90723C9.7092 3.90723 7.67146 4.82033 6.19531 6.29412L7.52706 7.62373C8.65022 6.48635 10.2226 5.7815 11.9395 5.7815Z" fill="url(#paint1_linear_3646_69543)"/>
                                <path d="M11.9406 18.2758C11.8283 18.2758 11.732 18.2758 11.6197 18.2598L11.5234 20.1341C11.6518 20.1341 11.7962 20.1501 11.9246 20.1501C14.1709 20.1501 16.2086 19.237 17.6848 17.7632L16.353 16.4336C15.2299 17.587 13.6735 18.2758 11.9406 18.2758Z" fill="url(#paint2_linear_3646_69543)"/>
                                <path d="M15.4713 6.87024L17.0598 5.70082C15.6639 4.57946 13.8829 3.89062 11.9414 3.89062V5.7649C13.2571 5.78092 14.4765 6.1814 15.4713 6.87024Z" fill="url(#paint3_linear_3646_69543)"/>
                                <path d="M20.0955 12.0291C20.0955 11.5325 20.0474 11.0519 19.9672 10.5713L18.2183 11.8689C18.2183 11.9169 18.2183 11.981 18.2183 12.0291C18.2183 13.8713 17.416 15.5213 16.1484 16.6587L17.416 18.0524C19.0526 16.5786 20.0955 14.4159 20.0955 12.0291Z" fill="#21A038"/>
                                <path d="M11.947 18.2755C10.1018 18.2755 8.44919 17.4745 7.30999 16.209L5.91406 17.4745C7.40626 19.1245 9.55631 20.1498 11.947 20.1498V18.2755Z" fill="url(#paint4_linear_3646_69543)"/>
                                <path d="M7.7557 7.39955L6.48813 6.00586C4.83548 7.49567 3.80859 9.64227 3.80859 12.0292H5.68587C5.68587 10.2029 6.48813 8.53693 7.7557 7.39955Z" fill="url(#paint5_linear_3646_69543)"/>
                            </g>
                            <rect x="0.375" y="0.375" width="23.25" height="23.25" rx="11.625" stroke="#E4E4E4" stroke-width="0.75"/>
                            <defs>
                                <linearGradient id="paint0_linear_3646_69543" x1="6.00513" y1="17.5367" x2="4.08917" y2="12.0073" gradientUnits="userSpaceOnUse">
                                    <stop offset="0.1444" stop-color="#F2E913"/>
                                    <stop offset="0.3037" stop-color="#E7E518"/>
                                    <stop offset="0.5823" stop-color="#CADB26"/>
                                    <stop offset="0.891" stop-color="#A3CD39"/>
                                </linearGradient>
                                <linearGradient id="paint1_linear_3646_69543" x1="6.73043" y1="6.07682" x2="11.599" y2="4.22448" gradientUnits="userSpaceOnUse">
                                    <stop offset="0.0592" stop-color="#0FA8E0"/>
                                    <stop offset="0.5385" stop-color="#0099F9"/>
                                    <stop offset="0.9234" stop-color="#0291EB"/>
                                </linearGradient>
                                <linearGradient id="paint2_linear_3646_69543" x1="11.4132" y1="18.5513" x2="17.2158" y2="17.242" gradientUnits="userSpaceOnUse">
                                    <stop offset="0.1226" stop-color="#A3CD39"/>
                                    <stop offset="0.2846" stop-color="#86C339"/>
                                    <stop offset="0.8693" stop-color="#21A038"/>
                                </linearGradient>
                                <linearGradient id="paint3_linear_3646_69543" x1="11.5557" y1="5.08982" x2="16.3812" y2="6.57632" gradientUnits="userSpaceOnUse">
                                    <stop offset="0.0566" stop-color="#0291EB"/>
                                    <stop offset="0.79" stop-color="#0C8ACB"/>
                                </linearGradient>
                                <linearGradient id="paint4_linear_3646_69543" x1="6.39139" y1="17.7789" x2="11.5731" y2="19.7119" gradientUnits="userSpaceOnUse">
                                    <stop offset="0.1324" stop-color="#F2E913"/>
                                    <stop offset="0.2977" stop-color="#EBE716"/>
                                    <stop offset="0.5306" stop-color="#D9E01F"/>
                                    <stop offset="0.8023" stop-color="#BBD62D"/>
                                    <stop offset="0.9829" stop-color="#A3CD39"/>
                                </linearGradient>
                                <linearGradient id="paint5_linear_3646_69543" x1="5.23703" y1="12.2555" x2="7.30886" y2="6.87458" gradientUnits="userSpaceOnUse">
                                    <stop offset="0.0698" stop-color="#A3CD39"/>
                                    <stop offset="0.2599" stop-color="#81C55F"/>
                                    <stop offset="0.9216" stop-color="#0FA8E0"/>
                                </linearGradient>
                                <clipPath id="clip0_3646_69543">
                                    <rect width="16.5" height="16.5" fill="white" transform="translate(3.75 3.75)"/>
                                </clipPath>
                            </defs>
                        </svg>
                    </div>
                </div>
            </div>
            <div class="chastyami-split">
                <div class="chastyami-split__title font-bold text-h4">Разбейте оплату на части без переплат</div>
                <div class="chastyami-split__scheme">
                    <div class="chastyami-split__subtitle font-bold">График платежей</div>
                    <div class="chastyami-split__steps">
                        <div class="chastyami-split__steps-item is-active">
                            <div class="chastyami-split__steps-line"></div>
                            <div class="chastyami-split__steps-caption text-caption text-medium">Сегодня</div>
                            <div class="chastyami-split__steps-num font-bold">25%</div>
                        </div>
                        <div class="chastyami-split__steps-group">
                            <div class="chastyami-split__steps-item">
                                <div class="chastyami-split__steps-multiline">
                                    <div></div>
                                    <div></div>
                                    <div></div>
                                </div>
                                <div class="chastyami-split__steps-caption text-caption text-medium">Еще 3 платежа раз в 2 недели</div>
                                <div class="chastyami-split__steps-num font-bold">по 25%</div>
                            </div>
                            <div class="chastyami-split__steps-item">
                                <div class="chastyami-split__steps-line"></div>
                                <div class="chastyami-split__steps-caption text-caption text-medium">Через 2 недели</div>
                                <div class="chastyami-split__steps-num font-bold">25%</div>
                            </div>
                            <div class="chastyami-split__steps-item">
                                <div class="chastyami-split__steps-line"></div>
                                <div class="chastyami-split__steps-caption text-caption text-medium">Через 4 недели</div>
                                <div class="chastyami-split__steps-num font-bold">25%</div>
                            </div>
                            <div class="chastyami-split__steps-item">
                                <div class="chastyami-split__steps-line"></div>
                                <div class="chastyami-split__steps-caption text-caption text-medium">Через 6 недель</div>
                                <div class="chastyami-split__steps-num font-bold">25%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <ul class="chastyami-feats">
                <li class="chastyami-feats__item">
                    <img src="<?=MARKUP_PATH?>images/plait-feats-1.svg" alt="" class="chastyami-feats__icon">
                    <div class="chastyami-feats__text">Добавляйте товары в корзину</div>
                </li>
                <li class="chastyami-feats__item">
                    <img src="<?=MARKUP_PATH?>images/plait-feats-2.svg" alt="" class="chastyami-feats__icon">
                    <div class="chastyami-feats__text">Выбирайте способ оплаты Плайтом</div>
                </li>
                <li class="chastyami-feats__item">
                    <img src="<?=MARKUP_PATH?>images/plait-feats-3.svg" alt="" class="chastyami-feats__icon">
                    <div class="chastyami-feats__text">Оплачивайте сегодня только <div class="font-bold">25% картой любого банка</div></div>
                </li>
                <li class="chastyami-feats__item">
                    <img src="<?=MARKUP_PATH?>images/plait-feats-4.svg" alt="" class="chastyami-feats__icon">
                    <div class="chastyami-feats__text">Получайте товар выбранным способом</div>
                </li>
                <li class="chastyami-feats__item">
                    <img src="<?=MARKUP_PATH?>images/plait-feats-5.svg" alt="" class="chastyami-feats__icon">
                    <div class="chastyami-feats__text">Оставшиеся 75% будут списываться <div>с вашей карты по 25% каждые 2 недели</div></div>
                </li>
            </ul>
            <div class="chastyami-detail">
                <div class="chastyami-detail__title font-bold">Подробнее об оплате Плайтом</div>
                <div class="chastyami-detail__content">
                    <dl>
                        <dt class="font-semibold">Что такое оплата Плайтом?</dt>
                        <dd class="text-body">Это короткая мгновенная беспроцентная рассрочка. Вы оплачиваете сразу только 25% от суммы покупки, а оставшиеся части будут списываться автоматически с привязанной карты раз в 2 недели по графику.</dd>
                        <dt class="font-semibold">Есть ли переплата?</dt>
                        <dd class="text-body">Нет. Вы ничего не переплачиваете. Нет никаких скрытых комиссий.</dd>
                        <dt class="font-semibold">Это кредит?</dt>
                        <dd class="text-body">Нет, это не кредит. Кредитный договор не оформляется.</dd>
                        <dt class="font-semibold">Как будут списывать деньги за оставшиеся части?</dt>
                        <dd class="text-body">Всё работает также как в сервисах подписки, например, Яндекс.Музыка или ivi. Вы делаете первый платёж, а дальше с вашей карты списываются средства один раз в 2 недели.</dd>
                    </dl>
                </div>
            </div>
        </div>
        <div class="chastyami-modal__footer">
            <div>Остались вопросы?</div>
            <div class="chastyami-modal__footer-phone font-bold"><a href="" class="link">8 (800) 302-02-51</a></div>
        </div>
    </div>
</div>
<div class="modal-container modal" id="size-guide-dress">
    <div class="modal__content common-modal common-modal_size_l common-modal_style_sticky js-size-guide">
        <div class="common-modal__header">
            <div class="common-modal__title">
                Размеры одежды
            </div>
            <button role="button" class="common-modal__close button button_size_xs js-sidebar-close">
                <svg role="img" viewBox="0 0 24 24" class="icon icon_close-large button__icon">
                    <path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M19 19L5 5"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M5 19L19 5"/>
                </svg>
            </button>
        </div>
        <div class="common-modal__main">
            <div class="common-modal__content typography">
                <ul data-style="anchors">
                    <li><a href="#size-guide-1">Женская размерная сетка плечевых изделий, трикотажных брюк и шорт</a></li>
                    <li><a href="#size-guide-2">Женская размерная сетка текстильных брюк, шорт и юбок</a></li>
                    <li><a href="#size-guide-3">Женская размерная сетка Denim</a></li>
                    <li><a href="#size-guide-4">Мужская размерная сетка  плечевых изделий, трикотажных брюк и шорт</a></li>
                    <li><a href="#size-guide-5">Мужская размерная сетка текстильных брюк, Denim и шорт</a></li>
                </ul>
                <p>Для определения размера, сделайте замеры фигуры согласно указанным схемам. Результаты сравните с таблицей соответствия и выберите свой размер.</p>
                <div class="size-scheme">
                    <div class="size-scheme__item">
                        <img src="<?=MARKUP_PATH?>images/size-scheme-male.svg" alt="">
                    </div>
                    <div class="size-scheme__item">
                        <img src="<?=MARKUP_PATH?>images/size-scheme-female.svg" alt="">
                    </div>
                </div>
                <p><b class="highlight highlight_green">Рост</b> — измеряется без обуви от макушки до основания ног в прямом положении тела.</p>
                <p><b class="highlight highlight_green">Обхват груди</b> — измеряется горизонтально вокруг туловища на уровне подмышечных впадин по наиболее выступающим точкам груди.</p>
                <p><b class="highlight highlight_green">Обхват талии</b> — измеряется горизонтально вокруг туловища по самому узкому месту на уровне линии талии.</p>
                <p><b class="highlight highlight_green">Обхват бедер</b> — измеряется горизонтально вокруг туловища по наиболее выступающим точкам ягодиц.</p>
                <p><b class="highlight highlight_green">Обхват шеи</b> — измеряется вокруг шеи. Сзади над 7-м шейным позвонком, спереди по основанию шеи до яремной впадины.</p>
                <div class="size-table" id="size-guide-1">
                    <div class="size-table__caption">
                        Женская размерная сетка плечевых изделий, трикотажных брюк и шорт
                    </div>
                    <div class="size-table__wrapper">
                        <div class="size-table__content">
                            <table>
                                <tbody>
                                <tr>
                                    <th>EU</th>
                                    <td><b>XS</b></td>
                                    <td><b>S</b></td>
                                    <td><b>M</b></td>
                                    <td><b>L</b></td>
                                    <td><b>XL</b></td>
                                </tr>
                                <tr>
                                    <th>RU</th>
                                    <td>42</td>
                                    <td>44</td>
                                    <td>46–48</td>
                                    <td>50</td>
                                    <td>52–54</td>
                                </tr>
                                <tr>
                                    <th>Рост, см</th>
                                    <td>164–170</td>
                                    <td>170</td>
                                    <td>170</td>
                                    <td>170</td>
                                    <td>170</td>
                                </tr>
                                <tr>
                                    <th>Обхват груди, см</th>
                                    <td>84</td>
                                    <td>88</td>
                                    <td>92–96</td>
                                    <td>100</td>
                                    <td>104–108</td>
                                </tr>
                                <tr>
                                    <th>Обхват талии, см</th>
                                    <td>62</td>
                                    <td>66</td>
                                    <td>70–74</td>
                                    <td>78</td>
                                    <td>82–86</td>
                                </tr>
                                <tr>
                                    <th>Обхват бедер, см</th>
                                    <td>92</td>
                                    <td>96</td>
                                    <td>100–104</td>
                                    <td>108</td>
                                    <td>112–116</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="size-table" id="size-guide-2">
                    <div class="size-table__caption">
                        Женская размерная сетка текстильных брюк, шорт и юбок
                    </div>
                    <div class="size-table__wrapper">
                        <div class="size-table__content">
                            <table>
                                <tbody>
                                <tr>
                                    <th>EU</th>
                                    <td><b>XS</b></td>
                                    <td><b>S</b></td>
                                    <td><b>M</b></td>
                                    <td><b>L</b></td>
                                    <td><b>XL</b></td>
                                </tr>
                                <tr>
                                    <th>RU</th>
                                    <td>42</td>
                                    <td>44</td>
                                    <td>46–48</td>
                                    <td>50</td>
                                    <td>52–54</td>
                                </tr>
                                <tr>
                                    <th>Рост, см</th>
                                    <td>164–170</td>
                                    <td>170</td>
                                    <td>170</td>
                                    <td>170</td>
                                    <td>170</td>
                                </tr>
                                <tr>
                                    <th>Обхват талии, см</th>
                                    <td>62</td>
                                    <td>66</td>
                                    <td>70–74</td>
                                    <td>78</td>
                                    <td>82–86</td>
                                </tr>
                                <tr>
                                    <th>Обхват бедер, см</th>
                                    <td>92</td>
                                    <td>96</td>
                                    <td>100–104</td>
                                    <td>108</td>
                                    <td>112–116</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="size-table" id="size-guide-3">
                    <div class="size-table__caption">Женская размерная сетка Denim</div>
                    <div class="size-table__wrapper">
                        <div class="size-table__content">
                            <table>
                                <tbody>
                                <tr>
                                    <th>EU</th>
                                    <td><b>XS</b></td>
                                    <td><b>S</b></td>
                                    <td><b>M</b></td>
                                    <td><b>L</b></td>
                                    <td><b>XL</b></td>
                                </tr>
                                <tr>
                                    <th>RU</th>
                                    <td>42</td>
                                    <td>44</td>
                                    <td>46–48</td>
                                    <td>50</td>
                                    <td>52–54</td>
                                </tr>
                                <tr>
                                    <th>Рост, см</th>
                                    <td>164–170</td>
                                    <td>170</td>
                                    <td>170</td>
                                    <td>170</td>
                                    <td>170</td>
                                </tr>
                                <tr>
                                    <th>Обхват талии, см</th>
                                    <td>62</td>
                                    <td>66</td>
                                    <td>70–74</td>
                                    <td>78</td>
                                    <td>82–86</td>
                                </tr>
                                <tr>
                                    <th>Обхват бедер, см</th>
                                    <td>92</td>
                                    <td>96</td>
                                    <td>100–104</td>
                                    <td>108</td>
                                    <td>112–116</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="size-table" id="size-guide-4">
                    <div class="size-table__caption">
                        Мужская размерная сетка  плечевых изделий, трикотажных брюк и шорт
                    </div>
                    <div class="size-table__wrapper">
                        <div class="size-table__content">
                            <table>
                                <tbody>
                                <tr>
                                    <th>EU</th>
                                    <td><b>S</b></td>
                                    <td><b>M</b></td>
                                    <td><b>L</b></td>
                                    <td><b>XL</b></td>
                                    <td><b>XXL</b></td>
                                </tr>
                                <tr>
                                    <th>RU</th>
                                    <td>44</td>
                                    <td>46–48</td>
                                    <td>50</td>
                                    <td>52–54</td>
                                    <td>56</td>
                                </tr>
                                <tr>
                                    <th>Рост, см</th>
                                    <td>176</td>
                                    <td>176–182</td>
                                    <td>182</td>
                                    <td>182</td>
                                    <td>182</td>
                                </tr>
                                <tr>
                                    <th>Обхват груди, см</th>
                                    <td>88</td>
                                    <td>92–96</td>
                                    <td>100</td>
                                    <td>104–108</td>
                                    <td>112</td>
                                </tr>
                                <tr>
                                    <th>Обхват талии, см</th>
                                    <td>76</td>
                                    <td>80–84</td>
                                    <td>88</td>
                                    <td>92–96</td>
                                    <td>100</td>
                                </tr>
                                <tr>
                                    <th>Обхват бедер, см</th>
                                    <td>92</td>
                                    <td>96–100</td>
                                    <td>104</td>
                                    <td>108–112</td>
                                    <td>112–116</td>
                                </tr>
                                <tr>
                                    <th>Обхват шеи, см</th>
                                    <td>38</td>
                                    <td>39–40</td>
                                    <td>41</td>
                                    <td>42–43</td>
                                    <td>44</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="size-table" id="size-guide-5">
                    <div class="size-table__caption">Мужская размерная сетка текстильных брюк, Denim и шорт</div>
                    <div class="size-table__wrapper">
                        <div class="size-table__content">
                            <table>
                                <tbody>
                                <tr>
                                    <th>EU</th>
                                    <td><b>W28</b></td>
                                    <td><b>W30</b></td>
                                    <td><b>W32</b></td>
                                    <td><b>W34</b></td>
                                    <td><b>W36</b></td>
                                </tr>
                                <tr>
                                    <th>RU</th>
                                    <td>42</td>
                                    <td>44</td>
                                    <td>46–48</td>
                                    <td>50</td>
                                    <td>52–54</td>
                                </tr>
                                <tr>
                                    <th>Рост, см</th>
                                    <td>176</td>
                                    <td>176</td>
                                    <td>176–182</td>
                                    <td>182</td>
                                    <td>182</td>
                                </tr>
                                <tr>
                                    <th>Обхват груди, см</th>
                                    <td>72</td>
                                    <td>76</td>
                                    <td>80–84</td>
                                    <td>88</td>
                                    <td>92</td>
                                </tr>
                                <tr>
                                    <th>Обхват талии, см</th>
                                    <td>84</td>
                                    <td>88–92</td>
                                    <td>96–100</td>
                                    <td>104</td>
                                    <td>108</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal-container modal" id="size-guide-shoes">
    <div class="modal__content common-modal common-modal_size_l common-modal_style_sticky js-size-guide">
        <div class="common-modal__header">
            <div class="common-modal__title" id="size-guide-table">
                Размеры обуви
            </div>
            <button role="button" class="common-modal__close button button_size_xs js-sidebar-close">
                <svg role="img" viewBox="0 0 24 24" class="icon icon_close-large button__icon">
                    <path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M19 19L5 5"/>
                    <path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M5 19L19 5"/>
                </svg>
            </button>
        </div>
        <div class="common-modal__main">
            <div class="common-modal__content typography">
                <ul data-style="anchors">
                    <li><a href="#shoes-size-guide-1">Размерная сетка женской обуви</a></li>
                    <li><a href="#shoes-size-guide-2">Размерная сетка мужской обуви</a></li>
                    <li><a href="#shoes-size-guide-3">Размерная сетка детской обуви</a></li>
                </ul>
                <p>Не секрет, что некоторые, весьма известные бренды имеют собственную шкалу размеров. Вам приглянулась
                    пара, а имя бренда и размер незнакомы? Не торопитесь отказываться от покупки: подобрать обувь по
                    ноге достаточно просто.</p>
                <h3>Как выбрать обувь своего размера?</h3>
                <p>
                    Для Вашего удобства размеры всех брендов переведены на единый русский
                    размерный ряд.
                </p>
                <p>Определите Ваш размер по следующей схеме:</p>
                <div class="fitting-cards">
                    <div class="fitting-cards__item">
                        <div class="fitting-cards__inner">
                            <img src="<?= MARKUP_PATH ?>images/fit-guide-1.svg" alt="" class="fitting-cards__image"/>
                            <div class="fitting-cards__text">
                                Поставьте ногу на чистый лист бумаги
                            </div>
                        </div>
                    </div>
                    <div class="fitting-cards__item">
                        <div class="fitting-cards__inner">
                            <img src="<?= MARKUP_PATH ?>images/fit-guide-2.svg" alt="" class="fitting-cards__image"/>
                            <div class="fitting-cards__text">
                                Отметьте крайние границы ступни (см. рисунок)
                            </div>
                        </div>
                    </div>
                    <div class="fitting-cards__item">
                        <div class="fitting-cards__inner">
                            <img src="<?= MARKUP_PATH ?>images/fit-guide-3.svg" alt="" class="fitting-cards__image"/>
                            <div class="fitting-cards__text">
                                Измерьте расстояние между самыми удаленными точками стопы
                            </div>
                        </div>
                    </div>
                    <div class="fitting-cards__item">
                        <div class="fitting-cards__inner">
                            <img src="<?= MARKUP_PATH ?>images/fit-guide-4.svg" alt="" class="fitting-cards__image"/>
                            <div class="fitting-cards__text">
                                Найдите соответствующий размер в таблице
                                <a href="#size-guide-table">выше</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="size-table size-table_align_center" id="shoes-size-guide-1">
                    <div class="size-table__caption">
                        Размерная сетка женской обуви
                    </div>
                    <div class="size-table__wrapper">
                        <div class="size-table__content">
                            <table>
                                <tbody>
                                <tr>
                                    <td><b>Российский размер</b></td>
                                    <td><b>Размер производителя</b></td>
                                    <td><b>Размер стопы, см</b></td>
                                </tr>
                                <tr>
                                    <td>33</td>
                                    <td>33</td>
                                    <td>20.8 – 21.3</td>
                                </tr>
                                <tr>
                                    <td>34</td>
                                    <td>34</td>
                                    <td>21.4 – 22.0</td>
                                </tr>
                                <tr>
                                    <td>35</td>
                                    <td>35</td>
                                    <td>22.1 – 22.7</td>
                                </tr>
                                <tr>
                                    <td>36</td>
                                    <td>36</td>
                                    <td>22.8 – 23.3</td>
                                </tr>
                                <tr>
                                    <td>37</td>
                                    <td>37</td>
                                    <td>23.4 – 24.0</td>
                                </tr>
                                <tr>
                                    <td>38</td>
                                    <td>38</td>
                                    <td>24.1 – 24.7</td>
                                </tr>
                                <tr>
                                    <td>39</td>
                                    <td>39</td>
                                    <td>24.8 – 25.3</td>
                                </tr>
                                <tr>
                                    <td>40</td>
                                    <td>40</td>
                                    <td>25.4 – 25.9</td>
                                </tr>
                                <tr>
                                    <td>41</td>
                                    <td>41</td>
                                    <td>26.0 – 26.7</td>
                                </tr>
                                <tr>
                                    <td>42</td>
                                    <td>42</td>
                                    <td>26.8 – 27.3</td>
                                </tr>
                                <tr>
                                    <td>43</td>
                                    <td>43</td>
                                    <td>27.4 – 27.9</td>
                                </tr>
                                <tr>
                                    <td>44</td>
                                    <td>44</td>
                                    <td>28.0 – 28.7</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="size-table size-table_align_center" id="shoes-size-guide-2">
                    <div class="size-table__caption">
                        Размерная сетка мужской обуви
                    </div>
                    <div class="size-table__wrapper">
                        <div class="size-table__content">
                            <table>
                                <tbody>
                                <tr>
                                    <td><b>Российский размер</b></td>
                                    <td><b>Размер производителя</b></td>
                                    <td><b>Размер стопы, см</b></td>
                                </tr>
                                <tr>
                                    <td>38</td>
                                    <td>38</td>
                                    <td>24.1 – 24.7</td>
                                </tr>
                                <tr>
                                    <td>39</td>
                                    <td>39</td>
                                    <td>24.8 – 25.3</td>
                                </tr>
                                <tr>
                                    <td>40</td>
                                    <td>40</td>
                                    <td>25.4 – 25.9</td>
                                </tr>
                                <tr>
                                    <td>41</td>
                                    <td>41</td>
                                    <td>26.0 – 26.7</td>
                                </tr>
                                <tr>
                                    <td>42</td>
                                    <td>42</td>
                                    <td>26.8 – 27.3</td>
                                </tr>
                                <tr>
                                    <td>43</td>
                                    <td>43</td>
                                    <td>27.4 – 28.0</td>
                                </tr>
                                <tr>
                                    <td>44</td>
                                    <td>44</td>
                                    <td>28.1 – 28.7</td>
                                </tr>
                                <tr>
                                    <td>45</td>
                                    <td>45</td>
                                    <td>28.8 – 29.3</td>
                                </tr>
                                <tr>
                                    <td>46</td>
                                    <td>46</td>
                                    <td>29.4 – 30.0</td>
                                </tr>
                                <tr>
                                    <td>47</td>
                                    <td>47</td>
                                    <td>30.1 – 30.6</td>
                                </tr>
                                <tr>
                                    <td>48</td>
                                    <td>48</td>
                                    <td>30.7 – 31.3</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="size-table size-table_align_center" id="shoes-size-guide-3">
                    <div class="size-table__caption">
                        Размерная сетка детской обуви
                    </div>
                    <div class="size-table__wrapper">
                        <div class="size-table__content">
                            <table>
                                <tbody>
                                <tr>
                                    <td><b>Российский размер</b></td>
                                    <td><b>Размер производителя</b></td>
                                    <td><b>Размер стопы, см</b></td>
                                </tr>
                                <tr>
                                    <td>25</td>
                                    <td>24</td>
                                    <td>15.4 – 16.0</td>
                                </tr>
                                <tr>
                                    <td>26</td>
                                    <td>26</td>
                                    <td>16.1 – 16.7</td>
                                </tr>
                                <tr>
                                    <td>27</td>
                                    <td>27</td>
                                    <td>16.8 – 17.3</td>
                                </tr>
                                <tr>
                                    <td>28</td>
                                    <td>28</td>
                                    <td>17.4 – 18.0</td>
                                </tr>
                                <tr>
                                    <td>29</td>
                                    <td>29</td>
                                    <td>18.1 – 18.7</td>
                                </tr>
                                <tr>
                                    <td>30</td>
                                    <td>30</td>
                                    <td>18.8 – 19.3</td>
                                </tr>
                                <tr>
                                    <td>31</td>
                                    <td>31</td>
                                    <td>19.4 – 20.0</td>
                                </tr>
                                <tr>
                                    <td>32</td>
                                    <td>32</td>
                                    <td>20.1 – 20.7</td>
                                </tr>
                                <tr>
                                    <td>33</td>
                                    <td>33</td>
                                    <td>20.8 – 21.3</td>
                                </tr>
                                <tr>
                                    <td>34</td>
                                    <td>34</td>
                                    <td>21.4 – 22.0</td>
                                </tr>
                                <tr>
                                    <td>35</td>
                                    <td>35</td>
                                    <td>22.1 – 22.7</td>
                                </tr>
                                <tr>
                                    <td>36</td>
                                    <td>36</td>
                                    <td>22.8 – 23.3</td>
                                </tr>
                                <tr>
                                    <td>37</td>
                                    <td>37</td>
                                    <td>23.4 – 24.0</td>
                                </tr>
                                <tr>
                                    <td>38</td>
                                    <td>38</td>
                                    <td>24.1 – 24.7</td>
                                </tr>
                                <tr>
                                    <td>39</td>
                                    <td>39</td>
                                    <td>24.8 – 25.3</td>
                                </tr>
                                <tr>
                                    <td>40</td>
                                    <td>40</td>
                                    <td>25.4 – 25.9</td>
                                </tr>
                                <tr>
                                    <td>41</td>
                                    <td>41</td>
                                    <td>26.0 – 26.7</td>
                                </tr>
                                <tr>
                                    <td>42</td>
                                    <td>42</td>
                                    <td>26.8 – 27.3</td>
                                </tr>
                                <tr>
                                    <td>43</td>
                                    <td>43</td>
                                    <td>27.4 – 27.9</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?$component->arResult['CACHED_TPL_POPUP'] = ob_get_clean(); ?>

<? $this->SetViewTarget('AFTER-FOOTER') ?>
<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU"></script>
<? $this->EndViewTarget() ?>
