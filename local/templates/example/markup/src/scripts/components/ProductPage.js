import $ from 'jquery'
import { Swiper, Navigation, Mousewheel } from 'swiper/dist/js/swiper.esm.js'
import PhotoSwipe from 'photoswipe'
import PhotoSwipeUIDefault from 'photoswipe/dist/photoswipe-ui-default.js'
import ScrollMagic from 'scrollmagic'
import { controller } from './ScrollMagic'
import DetailShopsModal from './DetailShopsModal'
import QuickOrderForm from "./QuickOrderForm";

Swiper.use([Navigation, Mousewheel])

export default class ProductPage {
  constructor ($el, sidebar) {
    this.DOM = {}
    this.DOM.$el = $el
    this.sidebar = sidebar

    this.init()

    this.photoSwipeItems = this.getPhotoSwipeItems()
  }

  init () {
    this.cacheSelectors()
    this.createComponents()
    this.bindEvents()
  }

  cacheSelectors () {
    this.DOM.$swiper = this.DOM.$el.find('.product-page__photos')

    this.DOM.$thumbnails = this.DOM.$el.find('.product-page__thumbnails')
    this.DOM.$thumbnailsSwiper = this.DOM.$thumbnails.find('.swiper-container')
    this.DOM.$thumbnailsPrev = this.DOM.$thumbnails.find('.swiper-button-prev')
    this.DOM.$thumbnailsNext = this.DOM.$thumbnails.find('.swiper-button-next')

    this.DOM.$photos = this.DOM.$el.find('.product-page__photos a.swiper-slide')
    this.DOM.$lightbox = $('.pswp_product')
    this.DOM.$lightboxThumbnails = this.DOM.$lightbox.find(
      '.thumbnails-nav__item'
    )

    this.DOM.$header = $('.page__header')

    this.DOM.$mobileDetails = this.DOM.$header.find('.detailed-preview')

    this.DOM.$ratingLink = this.DOM.$el.find('.rating')

    this.DOM.$extraSlides = this.DOM.$el.find('.js-extra-slides')
    this.DOM.$extraThumbnail = this.DOM.$extraSlides.find('.thumbnail-card')
    this.DOM.$showMoreSlidesBtn = this.DOM.$extraSlides.find('button')

    this.DOM.$badges = this.DOM.$el.find('.product-page__badges')
  }

  createSwiper () {
    this.swiper = new Swiper(this.DOM.$swiper[0], {
      slidesPerView: 1,
      autoHeight: true,
      init: false,
      on: {
        init: () => {
          const activeSlide = this.swiper.slides[this.swiper.activeIndex]
          const video = $(activeSlide).find('video')[0]

          if (video) {
            video.play()
          }
        },
        slideChange: () => {
          const activeSlide = this.swiper.slides[this.swiper.activeIndex]
          const activeNavSlide = this.swiperNav.slides[this.swiper.activeIndex]
          const video = $(activeSlide).find('video')[0]

          const $slidesWithVideo = $(this.swiper.slides).filter(
            (_, el) => $(el).find('video').length
          )
          $slidesWithVideo.each((_, el) =>
            $(el)
              .find('video')[0]
              .pause()
          )

          if (video) {
            $(video).one('canplay', () => {
              this.swiper.updateAutoHeight()
            })

            video.currentTime = 0
            video.play()
          }

          this.DOM.$extraThumbnail.toggleClass(
            'is-active',
            activeNavSlide === undefined
          )

          $(this.swiperNav.slides).removeClass('is-active')

          if (!activeNavSlide) return

          $(activeNavSlide).addClass('is-active')

          if (!$(activeNavSlide).hasClass('swiper-slide-visible')) {
            this.swiperNav.slideTo(this.swiper.activeIndex)
          }
        }
      }
    })

    this.swiper.init()
  }

  createSwiperNav (direction = 'horizontal') {
    if (!this.DOM.$thumbnails.length) {
      return false
    }

    this.swiperNav = new Swiper(this.DOM.$thumbnailsSwiper[0], {
      slidesPerView: 'auto',
      simulateTouch: direction !== 'vertical',
      spaceBetween: direction === 'vertical' ? 8 : 4,
      direction: direction,
      init: false,
      watchSlidesVisibility: true,
      watchOverflow: true,
      mousewheel:
        direction === 'vertical'
          ? {
              forceToAxis: true,
              invert: true
            }
          : false,
      navigation: {
        prevEl: this.DOM.$thumbnailsPrev[0],
        nextEl: this.DOM.$thumbnailsNext[0]
      },
      on: {
        init: () => {
          $(this.swiperNav.slides[this.swiper.activeIndex]).addClass(
            'is-active'
          )

          $(this.swiperNav.slides).on('click', e => {
            e.preventDefault()
            this.swiper.slideTo($(e.currentTarget).index(), 0)
          })

          this.checkIfNavHasOverflow()
        },
        beforeDestroy: () => {
          $(this.swiperNav.slides).off('click')
        },
        update: () => {
          this.checkIfNavHasOverflow()
        },
        resize: () => {
          this.checkIfNavHasOverflow()
        }
      }
    })

    this.swiperNav.init()
  }

  getPhotoSwipeItems () {
    const items = []

    $.each(this.DOM.$photos, (idx, slide) => {
      const src = $(slide).attr('href')
      const size = $(slide)
        .data('size')
        .split('x')
      const msrc = this.DOM.$photos
        .eq(idx)
        .find('img')
        .attr('src')

      items.push({
        src: src,
        w: parseInt(size[0], 10),
        h: parseInt(size[1], 10),
        msrc: msrc
      })
    })

    return items
  }

  createComponents () {
    this.createSwiper()

    new ScrollMagic.Scene({
      duration: 0,
      offset:
        this.DOM.$el.offset().top +
        this.DOM.$el.height() -
        this.DOM.$mobileDetails.height()
    })
      .setClassToggle(this.DOM.$mobileDetails[0], 'is-visible')
      .addTo(controller)
  }

  sendAjax(form, action = '', onSuccess = function () {}, onError = function (errors) {}) {
    $.ajax({
      url: $(form).attr('action') + action,
      method: $(form).attr('method'),
    }).then((response) => {
      if (response.data) {
        this.data = response.data
      }

      if (response.status === 'success') {
        onSuccess()
      }
    }).fail((response) => {
      let data = response.responseJSON

      if (data && data.data.length !== 0) {
        this.data = data.data
      }

      if (data && data.errors) {
        onError(data.errors)
      }
    })
  }

  bindEvents () {
    this.DOM.$el.on('click', '.js-fast-order-shop-add', e => {
      e.preventDefault()

      const form = e.currentTarget;
      const cardElement = $(form).closest('[data-id]');
      const params = new URLSearchParams();
      const submitButton = $(form).find('button');
      let storeId = cardElement.data('id');
      let offerId = $('.js-sizeHiddenInput').data('offer-id') || $('.size-table-choice__item_selected').data('offer-id')

      params.append('items[]', `{"id":${offerId},"quantity":1}`);
      params.append('storeId', storeId);
      params.append('showPaySystems', '1');

      const url = `?${params.toString()}`;
      submitButton.addClass('is-loading');

      this.sendAjax(form, url, () => {
        submitButton.removeClass('is-loading');
        this.sidebar.open('#quick-order-form', el => {
          return new QuickOrderForm($(el), this.data, this.sidebar)
        })
      })
    })

    this.DOM.$ratingLink.on('click', e => {
      $('[href="#reviews"]').click()
      $('html, body').animate(
        {
          scrollTop: $('#reviews').offset().top - 200
        },
        {
          duration: 370,
          easing: 'linear'
        }
      )
    })

    this.DOM.$lightbox.on('click', '.js-sidebar-toggle', () => {
      this.photoSwipe.close()
    })

    this.DOM.$lightboxThumbnails.each((idx, el) => {
      $(el).on('click', e => {
        e.preventDefault()
        this.photoSwipe.goTo(idx)
      })
    })

    this.DOM.$swiper.on('click', '[data-size]', e => {
      e.preventDefault()
      const index = this.getIndexFromSrc(e.currentTarget.href)

      if (!index) return

      this.photoSwipe = new PhotoSwipe(
        this.DOM.$lightbox[0],
        PhotoSwipeUIDefault,
        this.photoSwipeItems,
        {
          index: index.relative,
          closeOnScroll: false,
          history: false,
          barsSize: { top: 0, bottom: 'auto' },
          getThumbBoundsFn: idx => {
            const thumbnail = $(this.DOM.$photos[idx]).find('img')[0]
            const pageYScroll =
              window.pageYOffset || document.documentElement.scrollTop
            const rect = thumbnail.getBoundingClientRect()

            return { x: rect.left, y: rect.top + pageYScroll, w: rect.width }
          },
          timeToIdle: false
        }
      )

      this.hideBadges().then(() => {
        this.photoSwipe.init()
      })

      this.photoSwipe.listen('initialZoomIn', () => {
        const index = this.photoSwipe.getCurrentIndex()

        this.DOM.$lightboxThumbnails
          .filter(`:eq(${index})`)
          .addClass('is-active')
          .siblings()
          .removeClass('is-active')
      })

      this.photoSwipe.listen('destroy', () => {
        this.showBadges()
      })

      this.photoSwipe.listen('afterChange', () => {
        const index = this.getIndexFromSrc(this.photoSwipe.currItem.src)

        if (!index) return

        this.swiper.slideTo(index.absolute, 0)

        this.DOM.$lightboxThumbnails
          .filter(`:eq(${index.relative})`)
          .addClass('is-active')
          .siblings()
          .removeClass('is-active')
      })
    })

    this.mq = window.matchMedia(`(max-width: 999px)`)
    this.mq.addListener(this.queryHandler.bind(this))

    this.queryHandler(this.mq)

    this.DOM.$extraThumbnail.on('click', e => {
      e.preventDefault()
      this.swiper.slideTo(this.swiper.slides.length, 0)
    })

    this.DOM.$showMoreSlidesBtn.on('click', e => {
      e.preventDefault()

      const $scripts = this.DOM.$showMoreSlidesBtn.siblings('script')
      const thumbnails = JSON.parse(
        $scripts.filter('[data-id="thumbnails"]').html()
      )
      const slides = JSON.parse($scripts.filter('[data-id="slides"]').html())
      const previousMaxIndex = this.swiperNav.slides.length - 1
      const isPreviousActiveIndexLast =
        this.swiper.activeIndex === this.swiper.slides.length - 1

      this.swiper.appendSlide(slides)
      this.swiperNav.appendSlide(thumbnails)

      $(this.swiperNav.$el)
        .parent()
        .addClass('product-page__thumbnails_extended')
      this.DOM.$extraSlides.remove()

      this.swiperNav.update()

      const $newSlides = $(
        $(this.swiperNav.slides)
          .toArray()
          .filter((_, idx) => idx > previousMaxIndex)
      )
      $newSlides.on('click', e => {
        e.preventDefault()
        this.swiper.slideTo($(e.currentTarget).index(), 0)
      })

      if (isPreviousActiveIndexLast) {
        $(this.swiperNav.slides)
          .eq(previousMaxIndex + 1)
          .addClass('is-active')
      }
    })

    $(document).on('click', '.js-product-tab', e => {
      e.preventDefault()
      const id = e.currentTarget.href.substring(
        e.currentTarget.href.indexOf('#')
      )
      const $target = $(`a[href="${id}"].tabbed-section__tab`)

      if ($target.length) {
        let scrollTop = $target.offset().top - this.DOM.$header.height()

        if ($(window).width() < 768) {
          scrollTop = scrollTop - this.DOM.$mobileDetails.height()
        }

        $target.trigger('click')
        $('html, body').animate({ scrollTop: scrollTop }, 250)

        if (id == '#availability') {
          try {
            ;(function () {
              var prefix = '',
                hash = 'aTckK00xEEvTfwwgRNJL',
                rtbhTags = []
              rtbhTags.push('pr_' + hash + '_offlinecheck')
              rtbhTags.push('pr_' + hash + '_uid_' + window.app.rtbUserCode)
              var key = '__rtbhouse.lid',
                lid = window.localStorage.getItem(key)
              if (!lid) {
                lid = ''
                var pool =
                  'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'
                for (var i = 0; i < 20; i++)
                  lid += pool.charAt(Math.floor(Math.random() * pool.length))
                window.localStorage.setItem(key, lid)
              }
              rtbhTags.push('pr_' + hash + '_lid_' + lid)
              var ifr = document.createElement('iframe'),
                sr = encodeURIComponent(
                  document.referrer ? document.referrer : ''
                ),
                su = encodeURIComponent(
                  document.location.href ? document.location.href : ''
                ),
                ifrSrc =
                  'https://' + prefix + 'creativecdn.com/tags?type=iframe',
                tmstmp = encodeURIComponent('' + Date.now())
              for (var i = 0; i < rtbhTags.length; i++) {
                ifrSrc += '&id=' + encodeURIComponent(rtbhTags[i])
              }
              ifrSrc += '&su=' + su + '&sr=' + sr + '&ts=' + tmstmp
              ifr.setAttribute('src', ifrSrc)
              ifr.setAttribute('width', '1')
              ifr.setAttribute('height', '1')
              ifr.setAttribute('scrolling', 'no')
              ifr.setAttribute('frameBorder', '0')
              ifr.setAttribute('style', 'display:none')
              ifr.setAttribute('referrerpolicy', 'no-referrer-when-downgrade')
              if (document.body) {
                document.body.appendChild(ifr)
              } else {
                window.addEventListener('DOMContentLoaded', function () {
                  document.body.appendChild(ifr)
                })
              }
            })()
          } catch (e) {}
        }
      }
    })

    this.DOM.$el.on('click', '.js-shops-toggle', e => {
      this.sidebar.open($(e.currentTarget).data('target'), el => {
        const $modal = $(el).find('.js-shops-modal')
        const data = JSON.parse($modal.find('.js-data').html())

        return new DetailShopsModal($modal, data)
      })
    })

    this.DOM.$el.on('click', '.js-delivery-toggle', e => {
      this.sidebar.open($(e.currentTarget).data('target'), el => {
        $('.js-adaptive-table', el).each(function () {
          const $table = $(this)
          const $ths = $table.find('thead th')
          const $tds = $table.find('tbody td:not([colspan])')
          const headers = []

          $ths.each(function () {
            headers.push($(this).text())
          })

          $tds.each(function () {
            $(this).attr('data-th', headers[$(this).index()])
          })
        })
      })
    })
  }

  queryHandler (query) {
    if (this.swiperNav) {
      this.swiperNav.destroy(true, true)
    }

    if (query.matches) {
      this.createSwiperNav()
    } else {
      this.createSwiperNav('vertical')
    }
  }

  getIndexFromSrc (src) {
    if (this.swiper) {
      const relative = $(this.swiper.slides)
        .filter('a')
        .toArray()
        .findIndex(el => el.href.indexOf(src) !== -1)
      const absolute = $(this.swiper.slides)
        .toArray()
        .findIndex(el => el.href && el.href.indexOf(src) !== -1)

      return { relative, absolute }
    }
  }

  checkIfNavHasOverflow () {
    if (!this.swiperNav) return

    $(this.swiperNav.$el)
      .parent()
      .parent()
      .toggleClass(
        'product-page__thumbnails-wrapper_no-overflow',
        this.swiperNav.isBeginning && this.swiperNav.isEnd
      )
  }

  hideBadges () {
    const deferred = $.Deferred()

    if (this.DOM.$badges) {
      this.DOM.$badges.addClass('is-invisible').one('transitionend', () => {
        deferred.resolve()
      })
    } else {
      deferred.resolve()
    }

    return deferred.promise()
  }

  showBadges () {
    this.DOM.$badges.removeClass('is-invisible')
  }
}
