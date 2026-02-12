import $ from 'jquery'
import CustomSelect from './CustomSelect'
import Core from '@uppy/core'
import Dashboard from '@uppy/dashboard'
import XHRUpload from '@uppy/xhr-upload'
import Russian from '@uppy/locales/lib/ru_RU'
import Inputmask from 'inputmask'

export default class CallBackForm {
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
    this.DOM.$response = this.DOM.$el.find('.js-response')
    this.DOM.$selects = this.DOM.$el.find('.custom-select')
    this.DOM.$phoneInput = this.DOM.$el.find('.js-phone-input')
    this.DOM.$fileInput = this.DOM.$el.find('.js-file-input')
    this.DOM.$successTpl = $(
      this.DOM.$el.find('script[data-template="success"]').html()
    )
  }

  createComponents () {
    this.action = this.DOM.$el.attr('data-action')
    this.method = this.DOM.$el.attr('method')

    this.uppy = Core({
      debug: false,
      autoProceed: true,
      locale: {
        ...Russian,
        strings: {
          ...Russian.strings,
          dropPaste: 'Перетащите файлы сюда или %{browse}, чтобы загрузить файлы с устройства',
          browse: 'нажмите'
        }
      },
      restrictions: {
        maxFileSize: null,
        maxNumberOfFiles: 1,
        minNumberOfFiles: null,
        allowedFileTypes: ['image/*', '.doc', '.docx', '.xls', '.xlsx', '.pdf']
      }
    })

    this.uppy.use(Dashboard, {
      target: this.DOM.$fileInput[0],
      inline: true,
      width: 'auto',
      height: 380,
      showLinkToFileUploadResult: false
    })

    this.uppy.use(XHRUpload, {
      endpoint: this.DOM.$fileInput[0].getAttribute('data-upload'),
      formData: true,
      fieldName: 'callback_file'
    })

    this.uppy.on('upload-success', (file, response) => {
      if (response.body.data.result) {
        setTimeout(function () {
          document.querySelector('.callback-file').value =
            response.body.data.result
        }, 500)
      }
      return true
    })

    this.DOM.$selects.each((idx, el) => new CustomSelect($(el)))
    this.DOM.$phoneInput.inputmask()

    this.validator = this.DOM.$el.validate({
      submitHandler: (form, e) => {
        e.preventDefault()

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
          const errors = {}

          if (data.status === 'success') {
            this.DOM.$el.replaceWith(this.DOM.$successTpl)
          } else {
            $.map(data.errors, val => {
              errors[val.code] = val.message
            })
            this.validator.showErrors(errors)
          }

          this.DOM.$submitButton.removeClass('is-loading')
        })
      }
    })
  }

  bindEvents () {
    this.DOM.$el.on('change', '.js-terms:checkbox', e => {
      const allCheckboxes = this.DOM.$el.find('.js-terms:checkbox');
      const allChecked = allCheckboxes.toArray().every(checkbox => checkbox.checked);
      this.DOM.$submitButton.attr('disabled', !allChecked);
    });
  }
}
