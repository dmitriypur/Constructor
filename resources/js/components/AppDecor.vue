<template>
  <div class="constructor__step step__options outer__panel-decor" id="step-4">
    <div class="constructor__step-title" v-if="!isMobile">
      <span>{{ constructorStore.activeStep }}/9</span>
      <p>ВЫБЕРИТЕ ДЕКОР {{ sideId ? 'ВНУТРЕННЕЙ' : 'ВНЕШНЕЙ' }} ПАНЕЛИ:</p>
    </div>
    <div class="constructor__cards">
      <div class="constructor__card card__flex">
        <div class="constructor__step-title" v-if="isMobile">
          <span>{{ constructorStore.activeStep }}/9</span>
          <p>ВЫБЕРИТЕ ДЕКОРАТИВНЫЕ ЭЛЕМЕНТЫ {{ sideId ? 'ВНУТРЕННЕЙ' : 'ВНЕШНЕЙ' }} ПАНЕЛИ:</p>
        </div>
        <app-image
            :sideId="sideId"
        ></app-image>
      </div>
      <div class="constructor__card">

        <p class="decor__elements-title">ДЕКОРАТИВНЫЕ ЭЛЕМЕНТЫ:</p>
        <div class="tabs">
          <div class="tab__navigation">
            <div class="tab__navigation-btns">
              <button
                  v-for="tab in availableCategories"
                  :key="tab.id"
                  @click="decorTab = tab.id"
                  type="button" class="tab__btn" :class="tab.id === decorTab ? 'active__tab' : ''"
              >{{ tabName(tab.name) }}</button>
            </div>
          </div>
          <div class="tab__content">
            <div class="tab__body">
                <div class="options-grid" >
                  <template v-for="decor in visibleDecors" :key="decor.id">
                    <div class="options-item"
                         @click="selectDecor(decor)"
                         :class="selected?.id === decor.id ? 'active' : ''"
                    >
                      <small>{{ decor.title }}</small>
                      <div class="bg-color">
                        <catalog-image :path="decor.img" />
                      </div>
                      <p>+ {{ decor.price ? decor.price : 0 }} Р</p>
                    </div>
                  </template>
                </div>
<!--              <button type="button" class="btn btn-grey">Показать еще цвета</button>-->
            </div>
          </div>
        </div>
        <div class="decor__top" v-if="!sideId">
          <template v-for="(option,id) in decorOptions" :key="id">
            <div class="decor__top-col">
              <p>
                {{ option.title }}
                <svg class="info-ico" @mouseover="infoVis = id" width="16" height="16"
                     viewBox="0 0 16 16" fill="none"
                     xmlns="http://www.w3.org/2000/svg">
                  <circle class="c-1" cx="8" cy="8" r="7.5" stroke="#ABABAB"/>
                  <rect x="7.35352" y="6.30273" width="1.05051" height="6.30303" fill="#ABABAB"/>
                  <circle class="c-2" cx="7.87877" cy="4.7274" r="0.525253" fill="#ABABAB"/>
                </svg>
              </p>
              <transition name="fade">
                            <span class="info" v-if="infoVis == id" @mouseout="infoVis = null">
                                <catalog-image :path="option.img" />
                                {{ option.desc }}
                            </span>
              </transition>
              <div class="decor__list">
                <div class="input__box" v-for="(item,id) in option.options" :key="id">
                  <input :type="item.type" :name="option.type" :id="option.type+'-'+id"
                         :checked="constructorStore.selections[option.type]?.optionIndex === id"
                         @change="selectOption(option, item, id)">
                  <label :for="option.type+'-'+id">{{
                      item.name
                    }}</label>
                  <p v-if="item.price > 0">+ {{ item.price }} Р</p>
                </div>
              </div>
            </div>
          </template>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';
import AppImage from './AppImage.vue';
import CatalogImage from './CatalogImage.vue';
import { useConstructorStore } from '../stores/constructor';

export default {
  name: 'AppDecor',
  components: { AppImage, CatalogImage },
  props: { sideId: Number, decorCategories: Array, isMobile: Boolean },
  setup() {
    return { constructorStore: useConstructorStore() };
  },
  data() {
    return { infoVis: null, decorTab: null, decors: [], decorOptions: [] };
  },
  computed: {
    selected() {
      return this.constructorStore.selections[this.sideId ? 'in-decor' : 'out-decor'];
    },
    availableCategories() {
      return this.decorCategories ?? this.constructorStore.selections['out-coating']?.decorCategories ?? [];
    },
    visibleDecors() {
      return this.decors.filter(decor => decor.decor_category_id === this.decorTab);
    },
  },
  methods: {
    selectDecor(decor) {
      this.constructorStore.select(decor.type, {
        ...decor,
        category: this.sideId ? 'Декор внутренней панели' : 'Декор внешней панели',
      });
    },
    selectOption(group, option, optionIndex) {
      this.constructorStore.select(group.type, {
        id: group.id,
        optionIndex,
        title: option.name,
        category: group.title,
        price: option.price,
      });
    },
    tabName(name) {
      return name.includes('Без элементов') ? 'Без элементов' : name;
    },
  },
  async mounted() {
    this.decorTab = this.selected?.decor_category_id ?? this.availableCategories[0]?.id;
    const decors = await axios.get('api/decors');
    this.decors = decors.data;
    if (!this.sideId) {
      const options = await axios.get('api/decor_options');
      this.decorOptions = options.data;
    }
  },
};
</script>

<style scoped>

span.info {
  display: block;
  width: 300px;
  background: #fff;
  padding: 10px;
  position: absolute;
  z-index: 11;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
  border-radius: 10px;
  top: 0;
  left: 0;
  font-size: 12px;
}

span.info img {
  width: 35%;
  height: auto;
  margin-right: 10px;
  pointer-events: none;
}
</style>
