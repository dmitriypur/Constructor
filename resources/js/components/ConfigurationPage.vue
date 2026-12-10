<template>
    <main class="configuration-page">
        <div class="constructor__container">
            <h1 ref="heading" class="page-title" tabindex="-1">Комплектация двери</h1>
            <div class="configuration">
                <section>
                    <h2>Контакты</h2>
                    <dl class="contacts">
                        <template v-for="(label, field) in contactFields" :key="field">
                            <dt>{{ label }}</dt>
                            <dd>{{ configuration.contacts[field] }}</dd>
                        </template>
                    </dl>

                    <h2>Выбранные позиции</h2>
                    <table>
                        <thead>
                            <tr><th scope="col">Позиция</th><th scope="col">Цена</th></tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in configuration.items" :key="index">
                                <td><span class="category">{{ item.category }}</span>{{ item.title }}</td>
                                <td>{{ formatPrice(item.price) }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr><th scope="row">Итого</th><td>{{ formatPrice(configuration.total) }}</td></tr>
                        </tfoot>
                    </table>
                </section>
                <div class="door-photos">
                    <figure v-for="(label, side) in doorSides" :key="side">
                        <img :src="configuration.photos[side].url" :alt="label" width="466" height="1001">
                        <figcaption>{{ label }}</figcaption>
                    </figure>
                </div>
            </div>

            <div class="actions">
                <button type="button" class="btn btn-white" @click="$emit('back')">К конструктору</button>
                <button type="button" class="btn btn-green" :disabled="preparing" @click="savePdf">
                    {{ preparing ? 'Готовим PDF…' : 'Скачать PDF' }}
                </button>
            </div>
            <p v-if="pdfError" role="alert">{{ pdfError }}</p>
        </div>
    </main>
</template>

<script>
import { contactFields, doorSides, formatPrice } from '../configuration';

export default {
    props: { configuration: { type: Object, required: true } },
    emits: ['back'],
    data() {
        return { contactFields, doorSides, preparing: false, pdfError: '' };
    },
    mounted() {
        this.$refs.heading.focus({ preventScroll: true });
    },
    methods: {
        formatPrice,
        async savePdf() {
            this.preparing = true;
            this.pdfError = '';
            try {
                const { downloadConfiguration } = await import('../downloadConfiguration');
                await downloadConfiguration(this.configuration);
            } catch {
                this.pdfError = 'Не удалось подготовить PDF. Попробуйте ещё раз.';
            } finally {
                this.preparing = false;
            }
        },
    },
};
</script>

<style scoped>
.configuration-page {
    padding: 110px 0 40px;
}

.page-title {
    font-size: clamp(26px, 4vw, 48px);
}

.configuration {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 32px;
    margin: 32px 0;
}

h2 {
    font-size: 20px;
    margin-bottom: 12px;
}

.contacts {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr);
    gap: 8px 16px;
    margin: 0 0 24px;
}

dd {
    margin: 0;
}

dd, td {
    overflow-wrap: anywhere;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

th, td {
    padding: 8px 0;
    border-bottom: 1px solid #d9d9d9;
}

th:last-child, td:last-child {
    padding-left: 12px;
    text-align: right;
    white-space: nowrap;
}

.category {
    display: block;
    font-size: 0.875em;
    color: #525252;
}

tfoot th, tfoot td {
    font-weight: 700;
    border: 0;
}

.door-photos {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    text-align: center;
}

figure {
    margin: 0;
}

figure img {
    display: block;
    width: 100%;
    height: auto;
    max-height: 480px;
    object-fit: contain;
    margin-bottom: 8px;
}

.actions {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 24px;
}

.actions .btn {
    width: auto;
    height: auto;
    min-height: 40px;
    margin: 0;
    padding: 8px 14px;
}

@media (max-width: 991.98px) {
    .configuration-page {
        padding: 80px 0 24px;
    }

    .configuration {
        grid-template-columns: minmax(0, 1fr);
    }
}
</style>
