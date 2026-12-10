<template>
  <div class="constructor__step step__options inner__panel-fittings" id="step-9">
    <div class="constructor__step-title" v-if="!isMobile">
      <span>{{ constructorStore.activeStep }}/9</span>
      <p>ВЫБЕРИТЕ ФУРНИТУРУ:</p>
    </div>
    <div class="constructor__cards">
      <div class="constructor__card card__flex">
        <div class="constructor__step-title" v-if="isMobile">
          <span>{{ constructorStore.activeStep }}/9</span>
          <p>ВЫБЕРИТЕ ФУРНИТУРУ:</p>
        </div>
        <app-image :side-id="1" />
      </div>
      <div class="constructor__card">
        <div class="tabs">
          <div class="tab__navigation">
            <div class="tab__navigation-btns">
              <button
                  v-for="category in visibleCategories"
                  :key="category.id"
                  type="button"
                  class="tab__btn"
                  :class="category.id === activeTab ? 'active__tab' : ''"
                  @click="activeTab = category.id"
              >{{ category.name }}</button>
            </div>
          </div>
          <div class="tab__content" :class="{'dop-option': activeTab == 3}">
            <div class="tab__body">
              <div class="decor__top" v-if="activeTab == 1">
                <div class="decor__top-col">
                  <p>
                    Количество замков:
                  </p>
                  <div class="decor__list">
                    <div class="input__box" v-for="item in 2" :key="item">
                      <input type="radio" name="lock" :id="'lock'+item" :value="item"
                             @change="constructorStore.setLockCount(item)"
                             :checked="item === countClosed"
                      >
                      <label :for="'lock'+item">{{ item }}</label>
                    </div>
                  </div>
                  <small v-if="countClosed == 1">Выберите 1 подходящий замок</small>
                  <small v-else>Выберите 2 подходящих замка</small>
                </div>
              </div>
              <div class="options-grid">
                <template v-for="fitting in visibleFittings" :key="fitting.id">
                  <div class="options-item"
                       :class="constructorStore.selections[fitting.name]?.id === fitting.id ? 'active' : ''"
                       v-if="!fitting.options"
                       @click="selectFitting(fitting)"
                  >
                    <small>{{ fitting.title }}</small>
                    <div class="bg-color">
                      <catalog-image :path="fitting.img" />
                    </div>
                    <p>+{{ fitting.price }} Р</p>
                    <span v-if="fitting.description">{{ fitting.description }}</span>
                  </div>
                  <div class="decor__list" v-else>
                    <small>{{ fitting.title }}</small>
                    <div class="input__box" v-for="(option,id) in fitting.options"
                         :key="id">
                      <input :type="option.type" :name="fitting.name" :id="fitting.name+'-'+id"
                             :placeholder="option.type === 'text' ? option.name : ''"
                             :value="option.type === 'text' ? customValue(fitting, id) : undefined"
                             :checked="option.type === 'radio' && constructorStore.selections[fitting.name]?.optionIndex === id"
                             @change="option.type === 'radio' && selectOption(fitting, option, id)"
                             @input="option.type === 'text' && selectOption(fitting, option, id, $event.target.value)">
                      <label :for="fitting.name+'-'+id" v-if="option.type === 'radio'">{{
                          option.name
                        }}</label>
                      <p v-if="option.price > 0">+{{ option.price }} Р</p>
                    </div>
                  </div>
                </template>
              </div>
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
  name: 'AppFittings',
  components: { AppImage, CatalogImage },
  props: { isMobile: Boolean },
  setup() {
    return { constructorStore: useConstructorStore() };
  },
  data() {
    return { activeTab: 1, categories: [], fittings: [] };
  },
  computed: {
    countClosed() {
      return this.constructorStore.lockCount;
    },
    visibleCategories() {
      return this.categories.filter(category => category.id !== 5 || !this.constructorStore.hasElectronicLock);
    },
    visibleFittings() {
      return this.fittings.filter(fitting => {
        if (fitting.fitting_categories_id !== this.activeTab) return false;
        if (fitting.options) return !fitting.type_id || fitting.type_id === this.constructorStore.assignmentId;
        if (fitting.type_id !== this.constructorStore.assignmentId) return false;
        return fitting.name !== 'closed' || Number(fitting.two_closed) + 1 === this.countClosed;
      });
    },
  },
  methods: {
    selectFitting(fitting) {
      const category = this.categories.find(item => item.id === fitting.fitting_categories_id);
      this.constructorStore.selectFitting({ ...fitting, category: category.name });
    },
    selectOption(fitting, option, optionIndex, value) {
      if (value !== undefined && !value.trim()) {
        if (this.constructorStore.selections[fitting.name]?.optionIndex === optionIndex) {
          delete this.constructorStore.selections[fitting.name];
        }
        return;
      }
      this.constructorStore.select(fitting.name, {
        id: fitting.id,
        optionIndex,
        customValue: value,
        title: value ?? option.name,
        category: fitting.title,
        price: option.price,
      });
    },
    customValue(fitting, index) {
      const selected = this.constructorStore.selections[fitting.name];
      return selected?.optionIndex === index ? selected.title : '';
    },
  },
  async mounted() {
    const [categories, fittings] = await Promise.all([
      axios.get('api/fitting_categories'),
      axios.get('api/closeds'),
    ]);
    this.categories = categories.data;
    this.fittings = fittings.data;
  },
};
</script>

<style scoped>
.dop-option .options-grid {
  display: block;
}

.decor__list {
  display: flex;
  flex-wrap: wrap;
  grid-column: 1;
}

.dop-option .options-grid .decor__list {
  margin-bottom: 30px;
}

.decor__list small {
  flex: 0 0 100%;
  margin-bottom: 10px;
}

.input__box p {
  font-size: 12px;
  margin-top: 10px;
  color: #2EB86F;
}

.input__box input[type=text] {
  padding: 14px;
  font-size: 14px;
  box-shadow: 0 10px 15px rgb(0 0 0 / 15%);
  background: #ffffff;
  border-radius: 6px;
  outline: none;
}

.input__box input[type=text]:focus {
  box-shadow: inset 0 10px 15px rgb(0 0 0 / 15%);
  outline: 2px solid #2EB86F;
}

@media (max-width: 991.98px) {
  .options-grid {
    flex-wrap: wrap;
  }

  .options-grid .options-item {
    flex: 0 0 45%;
    max-width: 140px;
  }
}

</style>
