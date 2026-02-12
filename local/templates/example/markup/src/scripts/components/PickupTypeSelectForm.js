import { getPlacemarkIcons } from '../utils/maps'
import Mustache from 'mustache'

export default class PickupTypeSelectForm {
  constructor ($el, app, modal, types) {
    this.DOM = {}
    this.DOM.$el = $el
    this.app = app
    this.modal = modal
    this.types = types

    this.init()
  }

  init () {
    this.cacheSelectors()
    this.renderList(this.types)
    this.bindEvents()
  }

  cacheSelectors () {
    this.DOM.$list = this.DOM.$el.find('.js-pickup-list')
    this.pickupFilter = this.DOM.$el.find('.js-pickup-filter').html()
  }

  bindEvents () {
    this.DOM.$el.find('[data-value]').on('click', e => {
      this.modal.type = e.currentTarget.dataset.value
      localStorage.setItem('predefinedTypePickup', e.currentTarget.dataset.value)
      this.app.sidebar.close()
      this.modal.open()
    })
  }

  renderList (types) {
    const titles = {
      'wildberries': 'Wildberries',
      'dpd': 'DPD',
      'boxberry': 'Boxberry',
      'lamoda': 'Lamoda',
      'ozon': 'OZON',
      'fivepost': '5 POST',
      'cdek' : 'CDEK'
    }

    let data = Object.entries(types).map(([key, item]) => {
      const stringKey = String(item);
      const title = titles[stringKey] ?? null;
      if (title !== null)
      {
        const { icon, baseActive, iconColor } = getPlacemarkIcons(`${item}.logo`);
        return {
          title: title,
          type: stringKey,
          iconSvgLogo: icon,
          iconSvgActive: baseActive,
          iconSvgColor: iconColor,
        };
      }
    }).filter(item => item !== null && item !== undefined);

    this.DOM.$list.html(Mustache.render(this.pickupFilter, { data }))
  }
}
