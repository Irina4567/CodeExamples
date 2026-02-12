/* global ymaps */
import $ from 'jquery'
import Shops from './Shops'
import scrollIntoView from '../utils/scrollIntoView'

export default class PickupForm extends Shops {
  cacheSelectors () {
    super.cacheSelectors()

    this.DOM.$shopsCards = this.DOM.$shopsNav.find('.pickup-card')
    this.DOM.$shopsBack = this.DOM.$el.find('.shops__back-icon')
  }

  createComponents () {
    const ZoomLayout = ymaps.templateLayoutFactory.createClass(
      `<div>
        <div class="button-group">
      <div class="button-group__item">
      <button type="button" class="link link_style_button">
        <svg role="img" viewBox="0 0 24 24" class="icon icon_plus link__icon">
        <g fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19.07V4.93"></path><path d="M4.93 12h14.14"></path></g>
        </svg>
      </button>
      </div>
      <div class="button-group__item">
        <button type="button" class="link link_style_button">
          <svg role="img" viewBox="0 0 24 24" class="icon icon_minus link__icon">
            <path fill="none" stroke="currentColor" stroke-width="2" d="M5.93 12h12.14"></path>
          </svg>
        </button>
      </div>
      </div>
      </div>`,
      {
        build: function () {
          ZoomLayout.superclass.build.call(this)

          this.zoomInCallback = ymaps.util.bind(this.zoomIn, this)
          this.zoomOutCallback = ymaps.util.bind(this.zoomOut, this)

          this._$buttons = $('button', this.getParentElement())

          this._$buttons.eq(0).bind('click', this.zoomInCallback)
          this._$buttons.eq(1).bind('click', this.zoomOutCallback)
        },
        clear: function () {
          this._$buttons.eq(0).unbind('click', this.zoomInCallback)
          this._$buttons.eq(1).unbind('click', this.zoomOutCallback)

          ZoomLayout.superclass.clear.call(this)
        },
        zoomIn: function () {
          const map = this.getData().control.getMap()
          map.setZoom(map.getZoom() + 1, { checkZoomRange: true })
        },
        zoomOut: function () {
          const map = this.getData().control.getMap()
          map.setZoom(map.getZoom() - 1, { checkZoomRange: true })
        }
      }
    )

    this.clusterer = new ymaps.Clusterer({
      clusterDisableClickZoom: false,
      clusterOpenBaloonOnClick: false,
      clusterIcons: [
        {
          href: 'images/cluster.gif',
          size: [24, 24],
          offset: [-12, -12]
        }
      ],
      clusterIconContentLayout: ymaps.templateLayoutFactory.createClass(
        `<div class="cluster-pin">{{ properties.geoObjects.length }}</div>`
      ),
      hasBaloon: false
    })

    this.map = new ymaps.Map(this.DOM.$map[0], {
      center: [55.76, 37.64],
      zoom: 10,
      controls: [],
      margin: [24, 0, 24, 0]
    })

    this.map.controls.add(
      new ymaps.control.ZoomControl({
        options: {
          layout: ZoomLayout,
          float: 'none',
          position: {
            top: 16,
            right: 16
          }
        }
      })
    )

    this.map.geoObjects.add(this.clusterer)
  }

  extractData () {
    const data = []
    this.DOM.$shopsCards.each((idx, el) => {
      const $el = $(el)
      const coords = $el.data('coords')
      const pickup = $el.data('pickup')
      const title = $el
        .find('.pickup-card__title')
        .text()
        .trim()
      const address = $.map(
        $el.find('.pickup-card__address .pickup-card__line'),
        (el, idx) => {
          return $(el)
            .text()
            .trim()
            .replace(/\n\s{2,}/g, '. ')
        }
      )

      let icon = ''
      let iconColor = ''
      let iconBaseColor = '#525252'
      let isShop = false

      if (pickup === 'boxberry') {
        iconColor = '#ED1651'
        icon = `<svg role="img" viewBox="0 0 15 15" class="icon icon_boxberry pin__icon">
            <circle fill="currentColor" cx="7.5" cy="1.5" r="1.5"></circle><g fill="currentColor"><circle cx="4.5" cy="4.5" r="1.5"></circle><circle cx="1.5" cy="7.5" r="1.5"></circle><circle cx="4.5" cy="10.5" r="1.5"></circle><circle cx="7.5" cy="7.5" r="1.5"></circle><circle cx="10.5" cy="4.5" r="1.5"></circle><circle cx="13.5" cy="7.5" r="1.5"></circle><circle cx="10.5" cy="10.5" r="1.5"></circle><circle cx="7.5" cy="13.5" r="1.5"></circle></g>
          </svg>`
      } else if (pickup === 'cdek') {
        icon = `<svg role="img" viewBox="0 0 14 14" class="icon icon_cdek pin__icon">
            <path fill="currentColor" d="M7 14c-1.5 0-3-.5-4.2-1.4.5-1.1 1.2-2.1 2.1-2.9.7-.7 1.5-1.3 2.3-1.9.8-.5 1.6-.9 2.5-1.3 1.3-.6 2.7-1.1 4.1-1.4 1.1 3.7-1.1 7.6-4.8 8.6-.7.2-1.4.3-2 .3zm-4.5-1.6c-.8-.6-1.4-1.5-1.8-2.4-.2-.4-.4-.9-.5-1.4-.5-2 0-4.1 1.2-5.8.6 1.1 1.8 2.9 1.9 2.9-.3.9-.6 1.7-.8 2.5-.1.7-.7 3.1-.7 3.1.3-.5.6-1.1 1-1.6s.9-1.1 1.3-1.5C4.7 7.6 5.4 7 6 6.5c1.1-.8 2.4-1.4 3.7-1.9 1.3-.3 2.4-.6 3.5-.8.2.4.3.7.5 1.1h-2.5s-.2 0-.6.2c-.6.1-1.2.3-1.7.5-.8.4-1.6.8-2.3 1.3-.8.6-1.6 1.3-2.3 2-.9 1-1.5 2.2-1.8 3.5zm6.3-8.8c-1.5 0-2.7 0-3.6-.1-.6 0-1.1-.1-1.6-.1-.4 0-.7-.1-1-.2-.3-.1-.7-.2-1-.4v-.1h-.1c.6-.9 1.5-1.5 2.4-2 .5-.2 1-.4 1.5-.5C6.6-.1 7.8 0 8.9.3c.6.2 1.2.4 1.7.7 1.1.6 1.9 1.5 2.5 2.6H8.8z"></path>
          </svg>`
      } else if (pickup === 'dpd') {
        iconColor = '#a90034'
        icon = `<svg role="img" viewBox="0 0 14 16.3" class="icon icon_dpd pin__icon">
          <path fill="currentColor" d="M9.7 7.3h-.2L9.1 7H9v-.5c0-.1 0-.2.1-.2l4.6-2.7L7.3.1c-.2-.1-.4-.1-.6 0L.4 3.5l7.2 4.2c.1 0 .1.1.1.2V14c0 .1-.1.2-.1.2l-.4.2H7l-.4-.2c-.1 0-.1-.1-.1-.2V8.6s0-.1-.1-.1L0 4.8V12c0 .2.1.3.3.4l6.5 3.8c.2.1.3.1.5 0l6.5-3.8c.1-.1.2-.3.3-.4V4.8L9.7 7.3z"></path>
        </svg>`
      } else if (pickup === 'lamoda') {
        iconColor = '#000000'
        icon = `<svg role="img" viewBox="0 0 14 12.673" class="icon icon_lamoda pin__icon">
          <path fill="currentColor" d="M7.383 9.905a1.561 1.561 0 01-.591-1.393 3.78 3.78 0 01.676-2.3 1.732 1.732 0 011.294-.432A3.513 3.513 0 0111 6.428c.299.335.447.778.409 1.225a3.697 3.697 0 01-.718 2.366 1.682 1.682 0 01-1.195.366 4.383 4.383 0 01-2.111-.479l-.002-.001zm3.588 1.746l-.1.76 2.123.262L14 4.456l-2.122-.261-.1.8h-.245a3.03 3.03 0 00-2.771-1.328 4.221 4.221 0 00-4.178 3.9c-.027.22-.041.441-.042.663a4.1 4.1 0 004.121 4.196 2.923 2.923 0 002.04-.774l.268-.001zM1.383 0L0 11.076l2.258.275L3.618.275 1.383 0z"></path>
        </svg>`
      } else if (pickup === 'pickpoint') {
        iconColor = '#f15922'
        icon = `<svg role="img" viewBox="0 0 14 14" class="icon icon_pickpoint pin__icon">
          <path fill="currentColor" d="M7 14a7 7 0 117-7v7H7zM2.5 7a4.5 4.5 0 109 0 4.5 4.5 0 00-9 0zM5 7a2 2 0 114.001.001A2 2 0 015 7z"></path>
        </svg>`
      } else if (pickup === 'svyaznoy') {
        iconColor = '#fe0b98'
        icon = `<svg role="img" viewBox="0 0 14 6.281" class="icon icon_svyaznoy pin__icon">
          <path fill="currentColor" d="M7 6.281c3.792 0 6.687-2.346 7-5.788L10.045 0a3.077 3.077 0 01-6.091 0L0 .493c.311 3.442 3.205 5.788 7 5.788"></path>
        </svg>`
      }

      if (!icon) {
        icon = $el.find('svg')[0].outerHTML
        iconColor = '#525252'
        iconBaseColor = '#52AE32'
        isShop = true
      }

      data.push({
        coords: coords,
        title: title,
        address: address,
        iconSvg: icon,
        iconActiveColor: iconColor,
        iconBaseColor: iconBaseColor,
        isShop: isShop ? 'pin__shop__content' : 'pin__content'
      })
    })

    return data
  }

  bindEvents () {
    this.map.events.add('sizechange', () => {
      this.map.setBounds(this.clusterer.getBounds(), {
        checkZoomRange: true,
        useMapMargin: true
      })
    })

    this.DOM.$shopsCards.on('click', '.pickup-card__main', e => {
      const $el = $(e.currentTarget).parents('.pickup-card')
      const index = $el.data('index')

      if ($el.hasClass('is-active')) {
        $el.removeClass('is-active')
        this.DOM.$el.removeClass('is-shop-selected')
        this.placemarks[index].properties.set(
          'iconColor',
          this.placemarks[index].properties.get('iconBaseColor')
        )
        this.map.panTo(this.mapCenter)
      } else {
        $el
          .addClass('is-active')
          .siblings('.is-active')
          .removeClass('is-active')
        this.DOM.$el.addClass('is-shop-selected')
        scrollIntoView(this.DOM.$shopsNav[0], $el[0])

        $.each(this.placemarks, (idx, el) => {
          el.properties.set({
            iconColor:
              idx === index
                ? this.placemarks[index].properties.get('iconActiveColor')
                : this.placemarks[index].properties.get('iconBaseColor')
          })
        })

        this.map.panTo(this.placemarks[index].geometry._coordinates)
      }
    })

    this.DOM.$tabs.each((idx, el) => {
      const $el = $(el)

      $el.on('click', () => {
        this.DOM.$sections
          .addClass('is-hidden')
          .eq(idx)
          .removeClass('is-hidden')

        this.DOM.$tabs
          .removeClass('is-active')
          .eq(idx)
          .addClass('is-active')

        if (this.DOM.$sections.eq(idx).hasClass('shops__map')) {
          scrollIntoView(document.body, this.DOM.$sections[idx])

          this.map.container.fitToViewport()
        }
      })
    })

    this.DOM.$shopsCards.on('click', '.js-pickup-select', e => {
      const $el = $(e.currentTarget).parents('.pickup-card')
      const $clone = $el.clone()
      const date = $el.find('select:first').val()

      $clone.find('.pickup-card__title').removeClass('link')
      $clone.find('select:first').val(date)
      $clone
        .removeClass('shops__item')
        .addClass('pickup-card_result')
        .addClass('is-active')

      window.app.sidebar.close({
        $el: $clone
      })
    })

    this.DOM.$searchInput.on('input', e => {
      this.setShopVisibility(e.target.value)
    })

    this.DOM.$shopsBack.on('click', () => {
      this.DOM.$shopsCards
        .filter('.is-active')
        .find('.pickup-card__main')
        .trigger('click')
    })
  }

  setShopVisibility (searchStr) {
    this.DOM.$shopsCards.map((idx, el) => {
      let searchMatch = true

      if (searchStr.length > 2) {
        searchMatch =
          $(el)
            .find('.pickup-card__title, .pickup-card__address')
            .text()
            .toLowerCase()
            .indexOf(searchStr.toLowerCase()) > -1
      }

      $(el)
        .toggleClass('is-hidden', !searchMatch)
        .attr('data-search-match', searchMatch)

      this.placemarks[idx].options.set('visible', searchMatch)
    })

    this.displayError(false)

    if (!this.DOM.$shopsCards.filter(':visible').length) {
      this.displayError(`По запросу «<b>${searchStr}</b>» ничего не найдено.`)
    }
  }

  updateMap () {
    this.placemarks = []

    const BalloonLayout = ymaps.templateLayoutFactory.createClass(
      `<div class="shop-balloon">
          <button type="button" class="shop-balloon__close nav-button link link_style_button">
            <svg role="img" viewBox="0 0 24 24" class="icon icon_close link__icon">
              <path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M16.98 17l-10-10"/><path fill="none" stroke="currentColor" stroke-width="2" stroke-miterlimit="10" d="M6.98 17l10-10"/>
            </svg>
          </button>
          <div class="shop-balloon__content">
            $[[options.contentLayout observeSize minWidth=240 maxWidth=240 maxHeight=360]]
          </div>
        </div>`,
      {
        build: function () {
          this.constructor.superclass.build.call(this)

          this._$element = $('.shop-balloon', this.getParentElement())

          this.applyElementOffset()

          this._$element
            .find('.shop-balloon__close')
            .on('click', $.proxy(this.onCloseClick, this))
        },
        clear: function () {
          this._$element.find('.shop-balloon__close').off('click')

          this.constructor.superclass.clear.call(this)
        },
        onSublayoutSizeChange: function () {
          BalloonLayout.superclass.onSublayoutSizeChange.apply(this, arguments)

          if (!this._isElement(this._$element)) {
            return
          }

          this.applyElementOffset()

          this.events.fire('shapechange')
        },
        applyElementOffset: function () {
          this._$element.css({
            left: -(this._$element[0].offsetWidth / 2),
            top: -(this._$element[0].offsetHeight + 10)
          })
        },
        onCloseClick: function (e) {
          e.preventDefault()

          this.events.fire('userclose')
        },
        getShape: function () {
          if (!this._isElement(this._$element)) {
            return BalloonLayout.superclass.getShape.call(this)
          }

          var position = this._$element.position()

          return new ymaps.shape.Rectangle(
            new ymaps.geometry.pixel.Rectangle([
              [position.left, position.top],
              [
                position.left + this._$element[0].offsetWidth,
                position.top + this._$element[0].offsetHeight + 10
              ]
            ])
          )
        },
        _isElement: function (element) {
          return element && element[0]
        }
      }
    )

    const BalloonContentLayout = ymaps.templateLayoutFactory.createClass(
      `<div class="shop-balloon__header">
          $[properties.balloonContentHeader]
        </div>
        <div class="shop-balloon__main">
          $[properties.balloonContent]
        </div>
        {% if properties.balloonContentFooter %}
        <div class="shop-balloon__footer">
          $[properties.balloonContentFooter]
        </div>
        {% endif %}`
    )

    $.each(this.results, (idx, data) => {
      this.placemarks.push(
        new ymaps.Placemark(
          data.coords,
          {
            iconColor: data.iconBaseColor,
            iconBaseColor: data.iconBaseColor,
            iconActiveColor: data.iconActiveColor,
            iconSvg: data.iconSvg,
            balloonContentHeader: data.title,
            balloonContent: data.address.join('<br>'),
            isShop: data.isShop
          },
          {
            iconLayout: 'default#imageWithContent',
            iconImageHref: '',
            iconImageSize: [24, 32],
            iconImageOffset: [-12, -32],
            iconContentLayout: ymaps.templateLayoutFactory.createClass(
              `<span class="pin">
              <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 32" width="24" height="32" class="pin__background">
                <path fill="$[properties.iconColor]" d="M24 12c0-6.6-5.4-12-12-12S0 5.4 0 12c0 2.5.8 5 2.3 7L12 32l9.7-13c1.5-2 2.3-4.5 2.3-7z"/>
              </svg>
                <span class="${data.isShop}">$[properties.iconSvg]</span>
              </span>`
            ),
            iconShadow: true,
            iconShadowLayout: 'default#image',
            iconShadowImageHref: '/upload/images/pin-shadow.png',
            iconShadowImageSize: [46, 53],
            iconShadowImageOffset: [-23, -36],
            balloonShadow: false,
            balloonLayout: BalloonLayout,
            balloonContentLayout: BalloonContentLayout
          }
        )
      )
    })

    $.each(this.placemarks, (idx, el) => {
      el.events.add('balloonopen', () => {
        this.DOM.$shopsCards
          .eq(idx)
          .filter(':not(.is-active)')
          .find('.pickup-card__title')
          .trigger('click')
      })

      el.events.add('balloonclose', () => {
        // this.map.panTo(this.mapCenter)
      })
    })

    this.clusterer.removeAll()
    this.clusterer.add(this.placemarks)
    this.map
      .setBounds(this.clusterer.getBounds(), {
        checkZoomRange: true,
        useMapMargin: true
      })
      .then(() => {
        this.mapCenter = this.map.getCenter()
      })
  }
}
