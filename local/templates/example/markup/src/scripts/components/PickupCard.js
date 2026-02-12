/* global ymaps */

export default class PickupCard {
  constructor ($el) {
    this.DOM = {}
    this.DOM.$el = $el
    //
    if (typeof ymaps !== 'undefined') {
      ymaps.ready(() => {
        this.init()
      })
    }
  }

  init () {
    this.cacheSelectors()
    this.createComponents()
  }

  cacheSelectors () {
    this.DOM.$map = this.DOM.$el.find('.pickup-card__map')
  }

  getPlacemarkProperties () {
    const pickup = this.DOM.$el.data('pickup')
    let icon = ''
    let iconColor = '#5DBA00'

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

    return {
      iconColor: iconColor,
      iconContent: icon
    }
  }

  createComponents () {
    this.coords = this.DOM.$el.data('coords')

    this.map = new ymaps.Map(this.DOM.$map[0], {
      center: this.coords,
      zoom: 10,
      controls: []
    })

    this.placemark = new ymaps.Placemark(
      this.coords,
      this.getPlacemarkProperties(),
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
            <span class="pin__content">$[properties.iconContent]</span>
          </span>`
        ),
        iconShadow: true,
        iconShadowLayout: 'default#image',
        iconShadowImageHref: '/upload/images/pin-shadow.png',
        iconShadowImageSize: [46, 53],
        iconShadowImageOffset: [-23, -36]
      }
    )

    this.map.geoObjects.add(this.placemark)
  }
}
