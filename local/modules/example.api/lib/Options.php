<?php

declare(strict_types = 1);

namespace Example\Api;

/**
 * class Options
 *
 * @package Example\Api
 */
class Options
{
    const TABS = [
        'main' => [
            'name' => 'Основные настройки',
            'description' => 'Базовые настройки магазина'
        ],
        'paginate' => [
            'name' => 'Пагинация',
            'description' => 'Настройки пагинации'
        ],
        'catalog' => [
            'name' => 'Каталог',
            'description' => 'Настройки каталога'
        ],
        'images' => [
            'name' => 'Изображения',
            'description' => 'Настройки изображений'
        ]
    ];

    const MAIN_OPTIONS = [
        [
            'title' => 'Активность токена',
            'code' => 'api_token_state',
            'type' => 'checkbox',
            'def_value' => 'Y'
        ],
        [
            'title' => 'Значение токена',
            'code' => 'api_token_value',
            'type' => 'string'
        ],
        [
            'title' => 'Название куки для локации',
            'code' => 'location_cookie_name',
            'type' => 'string',
            'def_value' => 'Example_GEO'
        ],
        [
            'title' => 'Адрес сайта',
            'code' => 'frontend_url',
            'type' => 'string',
            'def_value' => '/'
        ],
    ];

    const PAGINATE_OPTIONS = [
        [
            'title' => 'Значение лимита пагинации для отзывов',
            'code' => 'reviews_paginate_limit',
            'type' => 'number',
            'def_value' => '10'
        ],
        [
            'title' => 'Значение лимита пагинации для акций',
            'code' => 'actions_paginate_limit',
            'type' => 'number',
            'def_value' => '10'
        ],
        [
            'title' => 'Значение лимита пагинации для магазинов',
            'code' => 'shops_paginate_limit',
            'type' => 'number',
            'def_value' => '10'
        ],
        [
            'title' => 'Значение лимита пагинации для каталога',
            'code' => 'catalog_paginate_limit',
            'type' => 'number',
            'def_value' => '10'
        ],
        [
            'title' => 'Значение лимита пагинации для поиска',
            'code' => 'search_paginate_limit',
            'type' => 'number',
            'def_value' => '10'
        ],
    ];

    const CATALOG_OPTIONS = [
        [
            'title' => 'Показывать фильтр, если есть только один параметр',
            'code' => 'clear_single_param_filter',
            'type' => 'checkbox',
            'def_value' => 'Y'
        ],
    ];


    /**
     * @return int
     */
    public static function widthImageApp(): int
    {
        return (int) Option::get(self::moduleId(), 'width_image_app', 500);
    }

    const IMAGES_OPTIONS = [
//        [
//            'title' => 'Дефолтная ширина изображения для приложения',
//            'code' => 'width_image_default_app',
//            'type' => 'number',
//            'def_value' => '500'
//        ],
//        [
//            'title' => 'Дефолтная высота изображения для приложения',
//            'code' => 'height_image_default_app',
//            'type' => 'number',
//            'def_value' => '500'
//        ],
        [
            'title' => 'Ширина изображения для приложения (Продукт)',
            'code' => 'width_image_product_app',
            'type' => 'number',
            'def_value' => '500'
        ],
        [
            'title' => 'Высота изображения для приложения (Продукт)',
            'code' => 'height_image_product_app',
            'type' => 'number',
            'def_value' => '500'
        ],
        [
            'title' => 'Ширина большого изображения для приложения (Продукт)',
            'code' => 'width_image_large_product_app',
            'type' => 'number',
            'def_value' => '500'
        ],
        [
            'title' => 'Высота большого изображения для приложения (Продукт)',
            'code' => 'height_image_large_product_app',
            'type' => 'number',
            'def_value' => '500'
        ],
        [
            'title' => 'Ширина изображения-миниатюры для приложения (Продукт)',
            'code' => 'width_image_thumbnail_product_app',
            'type' => 'number',
            'def_value' => '500'
        ],
        [
            'title' => 'Высота изображения-миниатюры для приложения (Продукт)',
            'code' => 'height_image_thumbnail_product_app',
            'type' => 'number',
            'def_value' => '500'
        ],
        [
            'title' => 'Ширина изображения для приложения (Категория)',
            'code' => 'width_image_section_app',
            'type' => 'number',
            'def_value' => '500'
        ],
        [
            'title' => 'Высота изображения для приложения (Категория)',
            'code' => 'height_image_section_app',
            'type' => 'number',
            'def_value' => '500'
        ],
        [
            'title' => 'Ширина изображения-миниатюры для приложения (Категория)',
            'code' => 'width_image_small_section_app',
            'type' => 'number',
            'def_value' => '500'
        ],
        [
            'title' => 'Высота изображения-миниатюры для приложения (Категория)',
            'code' => 'height_image_small_section_app',
            'type' => 'number',
            'def_value' => '500'
        ],
    ];

    public static function getTabControl()
    {
        $tabs = [];
        foreach (self::TABS as $code => $tab)
        {
            $tabs[] = [
                'DIV' => $code . '_tab',
                'TAB' => $tab['name'],
                'TITLE' => $tab['description']
            ];
        }

        return new \CAdminTabControl('tabControl', $tabs);
    }

    public static function getTabParams()
    {
        return [
            'main_tab' => self::MAIN_OPTIONS,
            'paginate_tab' => self::PAGINATE_OPTIONS,
            'catalog_tab' => array_merge(self::CATALOG_OPTIONS, [
                [
                    'title' => 'Сортировка по умолчанию',
                    'code' => 'catalog_default_sort',
                    'type' => 'select',
                    'values' => Configuration::getFilterSortingOrder(),
                    'def_value' => 'actual-asc'
                ],
            ]),
            'images_tab' => self::IMAGES_OPTIONS
        ];
    }
}