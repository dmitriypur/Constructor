<template>
    <div class="constructor__step step__options outer__panel-threshold" id="step-5">
        <div class="constructor__step-title" v-if="!isMobile">
            <span>{{ constructorStore.activeStep }}/9</span>
            <p>ВЫБЕРИТЕ ПОРОГ ВХОДНОЙ ДВЕРИ:</p>
        </div>
        <div class="constructor__cards">
            <div class="constructor__card card__flex">
                <div class="constructor__step-title" v-if="isMobile">
                    <span>{{ constructorStore.activeStep }}/9</span>
                    <p>ВЫБЕРИТЕ ПОРОГ ВХОДНОЙ ДВЕРИ:</p>
                </div>
                <app-image />
            </div>
            <div class="constructor__card">
                <div class="tabs">
                    <div class="tab__content">
                        <div class="tab__body">
                            <div class="options-grid">
                                <template v-for="item in availableThresholds" :key="item.id">
                                    <div class="options-item"
                                         @click="selectThreshold(item)"
                                         :class="constructorStore.selections.threshold?.id === item.id ? 'active' : ''"
                                    >
                                        <small>{{ item.title }}</small>
                                        <div class="bg-color">
                                            <catalog-image :path="item.img" />
                                        </div>
                                        <p>{{ item.price ? '+ ' + item.price + ' Р' : 'бесплатно' }}</p>
                                        <span>{{ item.desc }}</span>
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
    name: 'AppThreshold',
    components: { AppImage, CatalogImage },
    props: { isMobile: Boolean },
    setup() {
        return { constructorStore: useConstructorStore() };
    },
    data() {
        return { thresholds: [] };
    },
    computed: {
        availableThresholds() {
            return this.thresholds.filter(item => item.type_id === this.constructorStore.assignmentId);
        },
    },
    methods: {
        selectThreshold(item) {
            this.constructorStore.select('threshold', { ...item, category: 'Порог' });
        },
    },
    async mounted() {
        const { data } = await axios.get('api/threshold');
        this.thresholds = data;
    },
};
</script>
