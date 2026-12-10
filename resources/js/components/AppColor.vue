<template>
  <div class="constructor__step step__options outer__panel-color" id="step-3">
    <div class="constructor__step-title" v-if="!isMobile">
      <span>{{ constructorStore.activeStep }}/9</span>
      <p>ВЫБЕРИТЕ ЦВЕТ {{ sideId ? 'ВНУТРЕННЕЙ' : 'ВНЕШНЕЙ' }} ПАНЕЛИ:</p>

    </div>
    <div class="constructor__cards">
      <div class="constructor__card card__flex">
        <div class="constructor__step-title" v-if="isMobile">
          <span>{{ constructorStore.activeStep }}/9</span>
          <p>ВЫБЕРИТЕ ЦВЕТ {{ sideId ? 'ВНУТРЕННЕЙ' : 'ВНЕШНЕЙ' }} ПАНЕЛИ:</p>
        </div>
        <app-image
            empty-color="img/color/contur.png"
            :sideId="sideId"
        ></app-image>
      </div>
      <div class="constructor__card">
        <div class="tabs">
          <div class="tab__navigation" v-if="colorCategories.length > 1">
            <div class="tab__navigation-btns">
              <template v-for="tab in colorCategories" :key="tab.id">
                <button @click="colorTab = tab.id"
                        type="button" class="tab__btn" :class="tab.id == colorTab ? 'active__tab' : ''">
                  {{ tab.name }}
                </button>
              </template>
            </div>
          </div>
          <div class="tab__content">
            <div class="tab__body">
                <div class="options-grid">
                  <template v-for="color in visibleColors" :key="color.id">
                    <div class="options-item"
                         @click="selectColor(color)"
                         :class="selected?.id === color.id ? 'active' : ''"
                    >
                      <small>{{ color.title }}</small>
                      <div class="bg-color">
                        <catalog-image :path="color.img" />
                      </div>
                      <p>+ {{ color.price }} Р</p>
                    </div>
                  </template>
                </div>
              <!--                            <button type="button" class="btn btn-grey">Показать еще цвета</button>-->
            </div>
          </div>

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
  name: 'AppColor',
  components: { AppImage, CatalogImage },
  props: { sideId: Number, isMobile: Boolean },
  setup() {
    return { constructorStore: useConstructorStore() };
  },
  data() {
    return {
      colorTab: null,
      colors: [],
    };
  },
  computed: {
    selected() {
      return this.constructorStore.selections[this.sideId ? 'in-color' : 'out-color'];
    },
    colorCategories() {
      return this.constructorStore.selections[this.sideId ? 'in-coating' : 'out-coating']?.colorCategories ?? [];
    },
    visibleColors() {
      return this.colors.filter(color => color.color_category_id === this.colorTab);
    },
  },
  methods: {
    selectColor(color) {
      this.constructorStore.select(color.type, {
        ...color,
        category: this.sideId ? 'Цвет внутренней панели' : 'Цвет внешней панели',
      });
    },
  },
  async mounted() {
    this.colorTab = this.selected?.color_category_id ?? this.colorCategories[0]?.id;
    const { data } = await axios.get('api/colors');
    this.colors = Array.isArray(data) ? data : data.data;
  },
};
</script>
