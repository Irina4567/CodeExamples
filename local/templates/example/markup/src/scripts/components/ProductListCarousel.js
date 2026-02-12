import { Swiper, Navigation } from 'swiper/dist/js/swiper.esm.js';

Swiper.use([Navigation]);

export default class ProductListCarousel {
  constructor($el) {
    this.DOM = { $el };
    this.init();
  }

  init() {
    this.cacheSelectors();
    this.setupSwiper();
    this.setupMouseTracking();
  }

  cacheSelectors() {
    this.DOM.$container = this.DOM.$el.find('.swiper-container');
    this.DOM.$wrapper = this.DOM.$container.find('.swiper-wrapper');
    this.DOM.$prev = this.DOM.$el.find('.swiper-button-prev');
    this.DOM.$next = this.DOM.$el.find('.swiper-button-next');
  }

  setupSwiper() {
    this.swiper = new Swiper(this.DOM.$container[0], {
      slidesPerView: 'auto',
      spaceBetween: 10,
      resistanceRatio: 0.6,
      navigation: {
        nextEl: this.DOM.$next[0],
        prevEl: this.DOM.$prev[0],
      },
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
        type: 'bullets',
      },
      simulateTouch: true,
      touchRatio: 1,
      allowTouchMove: true,
      shortSwipes: true,
      longSwipes: true,
      followFinger: false,
      resistance: false,
      freeMode: false,
      freeModeMomentum: false,
    });
  }

  setupMouseTracking() {
    const container = this.DOM.$container[0];
    let isTracking = false;

    container.addEventListener('mouseenter', (e) => {
      isTracking = true;
      this.updateSlideBasedOnCursor(e.clientX);
    });

    container.addEventListener('mouseleave', () => {
      isTracking = false;
      this.swiper.slideTo(0);
    });

    container.addEventListener('mousemove', (e) => {
      if (!isTracking) return;
      this.updateSlideBasedOnCursor(e.clientX);
    });
  }

  updateSlideBasedOnCursor(cursorX) {
    const containerRect = this.DOM.$container[0].getBoundingClientRect();
    const containerWidth = containerRect.width;
    const relativeX = cursorX - containerRect.left;
    const cursorPositionPercent = (relativeX / containerWidth) * 100;
    const totalSlides = this.swiper.slides.length;
    const targetIndex = Math.min(
      Math.floor((cursorPositionPercent / 100) * totalSlides),
      totalSlides - 1
    );

    // Переключаемся на нужный слайд без анимации
    this.swiper.slideTo(targetIndex, 0);
  }
}
