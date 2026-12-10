<template>
    <div class="constructor__step outer__panel-coating" id="step-2">
        <div class="constructor__step-title">
            <span>{{ constructorStore.activeStep }}/9</span>
            <p>Выберите покрытие {{ sideId ? 'ВНУТРЕННЕЙ' : 'ВНЕШНЕЙ' }} панели</p>
        </div>
        <div class="constructor__cards-wrap">
            <div class="constructor__cards">
                <template v-for="(coating) in coatings" :key="coating.id">
                    <div class="constructor__card coating"
                         v-if="coating.visible != 0"
                         :class="coating.id === selectedId ? 'active' : ''"
                         @click="constructorStore.selectCoating(coating)">
                        <p class="constructor__card-title">{{ coating.title }}</p>
                        <div class="constructor__card-image">
                            <catalog-image :path="coating.img" />
                        </div>
                        <div class="constructor__card-prices">
                            <p class="new-price">от <span>{{ coating.price }}</span> Р</p>
                            <p v-if="coating.old_price" class="old-price"><span>{{ coating.old_price }}</span> Р</p>
                        </div>
                        <div class="constructor__card-text">{{ coating.desc }}</div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</template>

<script>
import CatalogImage from './CatalogImage.vue';
import { useConstructorStore } from '../stores/constructor';

export default {
    name: 'AppCoating',
    components: { CatalogImage },
    props: { sideId: Number, coatings: Array },
    setup() {
        return { constructorStore: useConstructorStore() };
    },
    computed: {
        selectedId() {
            return this.constructorStore.selections[this.sideId ? 'in-coating' : 'out-coating']?.id;
        },
    },
};
</script>
