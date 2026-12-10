<template>
    <img v-if="url && !failed" :key="url" :src="url" alt="" @error="failed = true">
    <span v-else class="card-image-placeholder" role="img" aria-label="Изображение недоступно"></span>
</template>

<script setup>
import { computed, ref, watch } from 'vue';

const props = defineProps({ path: String });

const url = computed(() => props.path?.trim() ? `storage/${props.path}` : null);
const failed = ref(false);

watch(url, () => { failed.value = false; });
</script>

<style scoped>
.card-image-placeholder {
    display: inline-block;
    position: relative;
    width: 28px;
    height: 22px;
    border: 2px solid #ababab;
    border-radius: 4px;
    overflow: hidden;
    vertical-align: middle;
}

.card-image-placeholder::before,
.card-image-placeholder::after {
    content: '';
    position: absolute;
    background: #ababab;
}

.card-image-placeholder::before {
    width: 5px;
    height: 5px;
    top: 3px;
    left: 4px;
    border-radius: 50%;
}

.card-image-placeholder::after {
    width: 100%;
    height: 12px;
    bottom: 0;
    left: 0;
    clip-path: polygon(0 100%, 29% 42%, 46% 70%, 71% 0, 100% 78%, 100% 100%);
}
</style>
