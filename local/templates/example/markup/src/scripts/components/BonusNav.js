import $ from 'jquery'

export default class BonusNav {
  constructor ($el) {
    this.DOM = {}
    this.DOM.$el = $el

    this.init()
  }

  init () {
    this.cacheSelectors()
    this.bindEvents()
  }

  cacheSelectors () {
    this.DOM.$nav = this.DOM.$el.find('.profile-bonus__nav')
    this.DOM.$panels = this.DOM.$el.find('.profile-bonus__content')
  }

  bindEvents () {
    this.DOM.$nav.on('click', '.link', e => {
      const $target = $(e.currentTarget)

      if ($target.not('.is-active')) {
        $target
          .addClass('is-active')
          .siblings()
          .removeClass('is-active')

        this.DOM.$panels
          .eq($target.index())
          .show()
          .siblings('.profile-bonus__content')
          .hide()
      }
    })
  }
}
