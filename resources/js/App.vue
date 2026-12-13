<template>
  <section v-show="!showConfiguration" class="constructor">
    <div class="constructor__container">
      <h1 class="constructor__title">КОНСТРУКТОР ДВЕРЕЙ</h1>
      <div class="constructor__content-wrap">
        <div class="constructor__content">
          <div class="constructor__step" id="step-1" v-if="1 == activeStep">
            <div class="constructor__step-title">
              <span><span class="active-num">1</span>/9</span>
              <p>ВЫБЕРИТЕ НАЗНАЧЕНИЕ ДВЕРИ:</p>
            </div>
            <div class="constructor__cards">
              <div class="constructor__card assignment"
                   :class="item.id === constructorStore.assignmentId ? 'active' : ''"
                   v-for="item in assignments"
                   :key="item.id"
                   @click="constructorStore.selectAssignment(item)"
              >
                <p class="constructor__card-title">{{ item.title }}</p>
                <div class="constructor__card-image" v-html="item.code"></div>
                <div class="constructor__card-prices">
                  <p class="new-price">от <span>{{ item.price }}</span> Р</p>
                  <p class="old-price"><span>{{ item.old_price }}</span> Р</p>
                </div>
              </div>
            </div>
          </div>
          <div class="outer">
            <app-coating v-if="activeStep === 2" :side-id="0" :coatings="outerCoatings" />
            <app-color v-if="activeStep === 3" :side-id="0" :is-mobile="mobileSize" />
            <app-decor v-if="activeStep === 4" :side-id="0" :is-mobile="mobileSize" />
            <app-threshold v-if="activeStep === 5" :is-mobile="mobileSize" />
          </div>
          <div class="inner">
            <app-coating v-if="activeStep === 6" :side-id="1" :coatings="innerCoatings" />
            <app-color v-if="activeStep === 7" :side-id="1" :is-mobile="mobileSize" />
            <app-decor v-if="activeStep === 8" :side-id="1" :decor-categories="innerDecorCategories" :is-mobile="mobileSize" />
          </div>
          <app-fittings v-if="activeStep === 9" :is-mobile="mobileSize" />
          <app-finish v-if="activeStep === 10" :confirmation-id="quote.confirmation_id" @photos="photos = $event" />
        </div>
        <sidebar
            :layers="quote?.items ?? constructorStore.layers"
            :sum="quote?.total ?? constructorStore.sum"
            :isMobile="mobileSize"
            :step="activeStep"
            :active="constructorStore.canAdvance"
            :configuration-ready="Boolean(quote && photos)"
            :confirming="confirming"
            :quote-error="quoteError"
            @next="next"
            @prev="constructorStore.previous()"
            @configure="openConfiguration"
        ></sidebar>
      </div>
    </div>
  </section>
  <configuration-page
    v-if="showConfiguration"
    :configuration="configuration"
    @back="backToConstructor"
  />
</template>

<script>
import Sidebar from "./components/Sidebar.vue";
import AppCoating from "./components/AppCoating.vue";
import AppColor from "./components/AppColor.vue";
import AppDecor from "./components/AppDecor.vue";
import AppThreshold from "./components/AppThreshold.vue";
import AppFittings from "./components/AppFittings.vue";
import AppFinish from "./components/AppFinish.vue";
import ConfigurationPage from './components/ConfigurationPage.vue';
import debounce from 'lodash/debounce';
import axios from 'axios';
import { useConstructorStore } from './stores/constructor';

export default {
  name: 'App',
  components: { Sidebar, AppCoating, AppColor, AppDecor, AppThreshold, AppFittings, AppFinish, ConfigurationPage },
  props: { configurationUrl: { type: String, required: true } },
  setup() {
    return { constructorStore: useConstructorStore() };
  },
  data() {
    return {
      assignments: [],
      coatings: [],
      innerDecorCategories: [],
      photos: null,
      quote: null,
      confirming: false,
      quoteError: '',
      mobileSize: false,
      configuration: null,
      showConfiguration: false,
    };
  },
  computed: {
    activeStep() {
      return this.constructorStore.activeStep;
    },
    assignmentCoatings() {
      return this.coatings.filter(coating => coating.type_id === this.constructorStore.assignmentId);
    },
    outerCoatings() {
      return this.assignmentCoatings.filter(coating => coating.side === 'outer');
    },
    innerCoatings() {
      return this.assignmentCoatings.filter(coating => coating.side === 'inner');
    },
  },
  watch: {
    activeStep(step) {
      if (step !== 10) {
        this.photos = null;
        this.quote = null;
      }
      if (step !== 9) this.quoteError = '';
    },
  },
  methods: {
    openConfiguration(contacts) {
      if (!this.quote || !this.photos || this.showConfiguration) return;

      this.configuration = { contacts, items: this.quote.items, total: this.quote.total, photos: this.photos };
      window.history.pushState(null, '', this.configurationUrl);
      this.updatePage();
      window.scrollTo(0, 0);
    },
    updatePage() {
      this.showConfiguration = Boolean(this.configuration)
        && window.location.pathname === new URL(this.configurationUrl).pathname;
      document.title = this.showConfiguration ? 'Комплектация двери' : 'Конструктор';
    },
    backToConstructor() {
      window.history.back();
    },
    async next() {
      if (this.activeStep !== 9) {
        this.constructorStore.next();
        return;
      }
      if (this.confirming) return;

      const selection = this.constructorStore.quoteSelection;
      const snapshot = JSON.stringify(selection);
      const stillCurrent = () => this.activeStep === 9
        && snapshot === JSON.stringify(this.constructorStore.quoteSelection);

      this.confirming = true;
      this.quoteError = '';
      try {
        const { data } = await axios.post('api/constructor/quote', selection);
        if (stillCurrent()) {
          this.quote = data.data;
          this.constructorStore.next();
        }
      } catch (error) {
        if (stillCurrent()) {
          const errors = error.response?.data?.errors ?? {};
          this.quoteError = Object.values(errors)[0]?.[0] ?? 'Не удалось подтвердить стоимость. Попробуйте ещё раз.';
        }
      } finally {
        this.confirming = false;
      }
    },
    updateViewport() {
      this.mobileSize = window.innerWidth < 992;
    },
    async getCatalog() {
      const [assignments, coatings, decorCategories] = await Promise.all([
        axios.get('api/types'),
        axios.get('api/coating_childs'),
        axios.get('api/decor_categories'),
      ]);
      this.assignments = assignments.data;
      this.coatings = Array.isArray(coatings.data) ? coatings.data : coatings.data.data;
      this.innerDecorCategories = decorCategories.data.filter(category => category.sides_id === 2);
    },
  },
  mounted() {
    this.updateViewport();
    this.onResize = debounce(this.updateViewport, 100);
    window.addEventListener('resize', this.onResize);
    window.addEventListener('popstate', this.updatePage);
    this.getCatalog();
  },
  beforeUnmount() {
    window.removeEventListener('resize', this.onResize);
    window.removeEventListener('popstate', this.updatePage);
    this.onResize.cancel();
  },
};
</script>
