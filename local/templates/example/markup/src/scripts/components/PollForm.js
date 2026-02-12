import Mustache from 'mustache'

export default class PollForm {
  constructor ($el) {
    this.DOM = {}
    this.DOM.$el = $el

    this.init()
  }

  init () {
    this.cacheSelectors()
    this.createComponents()
    this.bindEvents()
  }

  cacheSelectors () {
    this.DOM.$submitButton = this.DOM.$el.find('.js-submit')
    this.DOM.$reset = this.DOM.$el.find('.js-reset-form')
    this.DOM.$errorsList = this.DOM.$el.find('.js-errors')

    this.successTpl = this.DOM.$el
      .find('script[data-template="success"]')
      .html()
    this.errorTpl = this.DOM.$el.find('script[data-template="error"]').html()
  }

  createComponents () {
    this.validator = this.DOM.$el.validate({
      submitHandler: this.handleSubmit.bind(this)
    })
  }

  bindEvents () {
    this.DOM.$el.on('click', '.js-reset-form', this.reset.bind(this))
  }

  handleSubmit (form, e) {
    e.preventDefault()

    this.action = $(form).attr('action')
    this.method = $(form).attr('method')
    this.query = $(form).serializeArray()

    this.query.push({
      name: 'sessid',
      value: window.app.sessid
    })

    this.DOM.$submitButton.addClass('is-loading')

    $.ajax({
      url: this.action,
      data: this.query,
      method: this.method
    }).then(data => {
      if (data.status === 'success') {
        this.handleSuccess()
      } else {
        this.handleErrors(data.errors)
      }

      this.DOM.$submitButton.removeClass('is-loading')
    })
  }

  handleErrors (errors) {
    const errorsObj = {}
    const errorsList = []

    $.map(errors, val => {
      const key = val?.customData?.field ?? null

      if (!key) {
        errorsList.push(val.message)
      } else {
        errorsObj[key] = val.message
      }
    })

    this.validator.showErrors(errorsObj)

    if (errorsList.length) {
      this.showCustomErrors(errorsList)
    }
  }

  handleSuccess () {
    window.scrollTo(0, 0)
    this.DOM.$el.html(this.successTpl)
  }

  showCustomErrors (errors) {
    this.DOM.$errorsList
      .empty()
      .removeClass('is-hidden')
      .append(Mustache.render(this.errorTpl, { errors }))
  }

  reset () {
    window.scrollTo(0, 0)
    window.location.reload()
  }
}
