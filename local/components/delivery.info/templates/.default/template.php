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
/** @var DeliveryInfoComponent|\Example\Base\Component\Base|CBitrixComponent $component */
?>

<form data-action="<?= $arParams['POST_FORM_ACTION_URI'] ?>" method="post" class="delivery-form form address-form">
    <div class="delivery-form__title">
        Укажите свой город для отображения доступных вариантов доставки.
    </div>
    <div class="delivery-form__input form__row">
        <label class="input">
            <input
                    type="text"
                    value="<?= $arParams['CURRENT_CITY'] ?>"
                    placeholder="Город доставки"
                    class="input__control js-city-input"
                    name="city"
            />
            <svg
                    role="img"
                    viewBox="0 0 24 24"
                    class="icon icon_valid input_status_success"
            >
                <circle
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-miterlimit="10"
                        cx="12"
                        cy="12"
                        r="9"
                />
                <path
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-miterlimit="10"
                        d="M8 12l3 3 6-6"
                />
            </svg>
            <input type="hidden" name="zip" class="js-zip-input" value="<?= $arParams['FULL_LOCATION_INFO']['postal_code'] ?? ''?>"/>
            <input type="hidden" name="fias" class="js-fias-input" value="<?= $arParams['FULL_LOCATION_INFO']['fias_id'] ?? ''?>"/>
            <input type="hidden" name="kladr" class="js-kladr-input" value="<?= $arParams['FULL_LOCATION_INFO']['kladr_id'] ?? ''?>"/>
        </label>

        <div
                class="notification notification_no-padding delivery-form__notification"
        >
            <div class="notification__inner">
                <svg
                        role="img"
                        viewBox="0 0 24 24"
                        class="icon icon_info notification__icon"
                >
                    <circle
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-miterlimit="10"
                            cx="12"
                            cy="12"
                            r="9"
                    />
                    <path
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-miterlimit="10"
                            d="M12 17v-6"
                    />
                    <path
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-miterlimit="10"
                            d="M12 9V7"
                    />
                </svg>

                <div class="notification__text">
                    Извините, но в указанный регион доставка не осуществляется
                </div>
            </div>
        </div>

        <div class="delivery-form__suggestions">
            <div class="delivery-form__suggestions-title">
                Популярные города
            </div>
            <div class="delivery-form__suggestions-list">
                  <span class="link link_style_decorated link_theme_green js-select-city"
                  >Москва</span
                  >
                <span class="link link_style_decorated link_theme_green js-select-city"
                >Санкт-Петербург</span
                >
                <span class="link link_style_decorated link_theme_green js-select-city"
                >Екатеринбург</span
                >
                <span class="link link_style_decorated link_theme_green js-select-city"
                >Новосибирск</span
                >
                <span class="link link_style_decorated link_theme_green js-select-city"
                >Ростов-на-Дону</span
                >
            </div>
        </div>
    </div>

    <script class="js-delivery-card-template" type="text/html">
        {{#items}}
        <div class="delivery-feats__item delivery-card">
            <div class="delivery-card__image">
                {{#image}}
                <img src="{{image}}" alt="{{name}}" title="{{name}}" {{{image_srcset}}}/>
                {{/image}}
            </div>
            <div class="delivery-card__main">
                <div class="delivery-card__title">{{name}}</div>
                <div class="delivery-card__text">
                    Стоимость: {{price}}<br>
                    Срок доставки: {{days}}<br>
                    {{#more_desc}}
                        {{.}}<br>
                    {{/more_desc}}
                    <span class="delivery-feat__text">{{more_info}}</span>
                </div>
                <div class="delivery-card__text"></div>
                <div class="delivery-card__list">
                    {{#fitting}}
                    <div class="delivery-card__list-item delivery-feat">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="delivery-feat__icon">
                            <path fill="#525352" d="M7.3 1.3l-6.1 6c-.4.4-.4 1 0 1.3l13.7 13.8c.3.4.8.5 1.3.6h6c.4 0 .7-.3.7-.7v-1.7c0-2.8-2.3-5.1-5-5.1-.3 0-.6-.2-.7-.5L14.6 4.7c-.1-.3-.3-.5-.7-.5H11c-.2 0-.4-.1-.5-.3L8.6 1.3c-.3-.4-.9-.5-1.3-.2.1.1.1.1 0 .2z"></path>
                            <path fill="none" stroke="#C7C7C6" stroke-width="2" stroke-linecap="round" d="M15.8 8H12M16.7 12H13"></path>
                            <path fill="#1D1D1B" d="M17.1 20.9L2.4 6.2 1.3 7.3c-.4.4-.4 1 0 1.3L15 22.4c.3.4.8.5 1.3.6h6c.4 0 .7-.3.7-.7v-1.4h-5.9z"></path>
                        </svg>
                        <div class="delivery-feat__text">
                            {{fitting}}
                        </div>
                    </div>
                    {{/fitting}}
                    {{#pay_card}}
                    <div class="delivery-card__list-item delivery-feat">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="delivery-feat__icon">
                            <path fill="#53AE47" d="M4 5h16c1.1 0 2 .9 2 2v10c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V7c0-1.1.9-2 2-2z"></path>
                            <path fill="none" stroke="#303030" stroke-width="3" d="M2 10h20"></path>
                            <path fill="none" stroke="#BACE32" d="M5 15h6"></path>
                        </svg>
                        <div class="delivery-feat__text">
                            Оплата картой при получении
                        </div>
                    </div>
                    {{/pay_card}}
                    {{#pay_cash}}
                    <div class="delivery-card__list-item delivery-feat">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="delivery-feat__icon">
                            <path fill="#FEC13B" d="M15 22H6c-1.1 0-2-.9-2-2v-1c0-.2 0-.4.1-.5-.1-.5 0-1.1.4-1.5L8 13.5c.4-.4.9-.5 1.3-.5h4.1c.8 0 1.5.7 1.5 1.5s-.6 1.5-1.4 1.5h-3c-.3 0-.5.2-.5.5s.2.5.5.5h5l5-3.7c.3-.3.7-.4 1.1-.4.4 0 .8.2 1.1.4.6.6.6 1.5 0 2.1l-6 5.9-.2.2c-.6.3-1 .5-1.5.5z"></path>
                            <path fill="#019046" d="M2 13h3c.6 0 1 .4 1 1v8c0 .6-.4 1-1 1H2c-.6 0-1-.4-1-1v-8c0-.6.4-1 1-1z"></path>
                            <circle fill="#FED800" cx="15" cy="6" r="5"></circle>
                        </svg>
                        <div class="delivery-feat__text">Оплата наличными</div>
                    </div>
                    {{/pay_cash}}
                    {{#reserve_days}}
                    <div class="delivery-card__list-item delivery-feat">
                        <span class="delivery-feat__count">{{reserve_days}}</span>
                        <span class="delivery-feat__text">{{reserve_text}}</span>
                    </div>
                    {{/reserve_days}}
                </div>
            </div>
        </div>
        {{/items}}
    </script>

</form>

<div class="delivery-feats"></div>