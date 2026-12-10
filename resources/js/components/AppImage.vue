<template>
    <div class="constructor__card-image left__card p-5">
        <img v-for="layer in layers" :key="layer.name" :src="`storage/${layer.photo}`" alt="">
    </div>
</template>

<script>
import { useConstructorStore } from '../stores/constructor';

export default {
    name: 'AppImage',
    props: { sideId: { type: Number, default: 0 }, emptyColor: String },
    setup() {
        return { constructorStore: useConstructorStore() };
    },
    computed: {
        layers() {
            const { selections } = this.constructorStore;
            const side = this.sideId ? 'in' : 'out';
            const defaultColor = this.sideId ? 'img/color/muar-grafit.png' : 'img/color/antik-bronza.png';

            // Match the stacking order in RenderConstructorImages.
            return [
                { name: 'color', photo: selections[`${side}-color`]?.photo || this.emptyColor || defaultColor },
                { name: 'decor', photo: selections[`${side}-decor`]?.photo },
                { name: 'threshold', photo: this.sideId ? null : selections.threshold?.photo },
                { name: 'closed', photo: selections.closed?.photo?.[this.sideId] },
                { name: 'doorknob', photo: selections.doorknob?.photo?.[this.sideId] },
            ].filter(layer => layer.photo);
        },
    },
};
</script>
