import { Swiper, Navigation } from 'swiper/dist/js/swiper.esm.js'

Swiper.use([Navigation])

export default class AboutCarousel {
  constructor ($el) {
    this.DOM = {}
    this.DOM.$el = $el

    this.init()
  }

  init () {
    this.cacheSelectors()
    this.createComponents()
  }

  cacheSelectors () {
    this.DOM.$container = this.DOM.$el.find('.swiper-container')
    this.DOM.$prev = this.DOM.$el.find('.swiper-button-prev')
    this.DOM.$next = this.DOM.$el.find('.swiper-button-next')
  }

  get slidesPerView () {
    return this.DOM.$el.data('swiper-slides-per-view') || 'auto'
  }

  createComponents () {
    const config = {
      spaceBetween: 16,
      slidesPerView: 'auto',
      navigation: {
        nextEl: this.DOM.$next[0],
        prevEl: this.DOM.$prev[0]
      },
      breakpointsInverse: true
    }

    const customSlidesPerView = parseInt(
      this.DOM.$el.data('swiper-slides-per-view')
    )

    if (customSlidesPerView) {
      config.breakpoints = {
        768: {
          slidesPerView: customSlidesPerView
        }
      }
    }

    this.swiper = new Swiper(this.DOM.$container[0], config)
  }
}
