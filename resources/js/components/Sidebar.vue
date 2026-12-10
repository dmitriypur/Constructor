<template>
    <div class="message__block" v-if="quoteError" style="background: #e15959" role="alert">
        <h3>{{ quoteError }}</h3>
    </div>
    <div v-if="!isMobile" class="constructor__sidebar" :style="downSidebar">
        <div class="sidebar__card final" v-if="openListDesctop">
            <p class="sidebar__card-title" @click="toggleOptionList">
                Выбрано
                <svg v-if="step == 10" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 0.77832L8.77817 8.55649L16.5563 0.77832" stroke="#2EB86F" stroke-width="2"/>
                </svg>
            </p>
            <div class="sum">
                <span>Сумма:</span>
                <p>от {{ sum }} Р</p>
            </div>
        </div>
        <div class="sidebar__card">
            <template v-if="!openListDesctop">
                <p class="sidebar__card-title" @click="toggleOptionList">
                    Выбрано
                    <svg class="rotate" v-if="step == 10" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1 0.77832L8.77817 8.55649L16.5563 0.77832" stroke="#2EB86F" stroke-width="2"/>
                    </svg>
                </p>
                <ul class="sidebar__card-options" >
                    <li v-for="(layer,id) in layers" :key="id"><span>{{ layer.category }}: </span>{{ layer.title }}</li>
                </ul>
                <hr>
                <div class="sum">
                    <span>Сумма:</span>
                    <p>от {{ sum }} Р</p>
                </div>
                <div class="btn-block">
                    <button type="button" class="btn btn-white" @click="$emit('prev')">Назад</button>
                    <button v-if="step != 10 && active" type="button" class="btn btn-green"
                            :disabled="confirming" @click="$emit('next')">{{ confirming ? 'Проверяем…' : 'Далее' }}
                    </button>
                </div>
            </template>

            <contact-form v-if="step === 10" :contacts="contacts" :ready="configurationReady"
                          :is-mobile="isMobile" @change="updateContact" @configure="$emit('configure', $event)" />
        </div>
    </div>
    <div v-else class="mobile__sidebar" :style="{'position': fixedToRelative}">
        <div class="sidebar__card">
            <div class="sidebar__card-header">
                <div class="sum">
                    <span>Сумма:</span>
                    <p>{{ sum }} Р</p>
                </div>
                <button v-if="step != 10 && active" type="button" class="btn btn-green"
                        :disabled="confirming" @click="$emit('next')">{{ confirming ? 'Проверяем…' : 'Далее' }}
                </button>
            </div>
            <div class="sidebar__card-content" v-if="step == 10">
                <ul v-if="openList" class="sidebar__card-options">
                    <li v-for="(layer,id) in layers" :key="id"><span>{{ layer.category }}: </span>{{ layer.title }}</li>
                </ul>
                <button @click="openList = !openList" type="button" class="btn-text">
                    {{ openList ? 'Свернуть' : 'Развернуть' }}
                </button>
            </div>
        </div>
        <contact-form v-if="step === 10" :contacts="contacts" :ready="configurationReady"
                      :is-mobile="isMobile" @change="updateContact" @configure="$emit('configure', $event)" />
    </div>
</template>

<script>
import ContactForm from './ContactForm.vue';

export default {
    name: 'Sidebar',
    components: { ContactForm },
    emits: ['next', 'prev', 'configure'],
    props: ['layers', 'sum', 'isMobile', 'step', 'active', 'configurationReady', 'confirming', 'quoteError'],
    data() {
        return {
            openList: false,
            openListDesctop: false,
            contacts: { phone: '', email: '', name: '', agree: true },
        };
    },
    computed: {
        fixedToRelative() {
            return this.step == 10 ? 'relative' : ''
        },
        downSidebar() {
            if (this.step == 1 || this.step == 2 || this.step == 6) {
                return 'padding-top: 160px'
            } else if (this.step == 10) {
                return 'padding-top: 97px'
            }
        },
    },
    watch: {
        step(step) {
            if (step === 10 && !this.isMobile) this.openListDesctop = true;
        },
    },
    methods: {
        updateContact(field, value) {
            this.contacts[field] = value;
        },
        toggleOptionList() {
            this.openListDesctop = !this.openListDesctop;
        },
    },
};
</script>

<style scoped>
.sidebar__card.final{
    display: flex;
    justify-content: space-between;
    align-items: center;
    min-height: unset;
    position: relative;
    margin-bottom: -30px;
    z-index: 99;
}
.sidebar__card.final p,
.sidebar__card.final .sum{
    margin: 0;
}
.sidebar__card.final p svg{
  cursor: pointer;
}
.sidebar__card.final .sum span{
    margin-right: 15px;
}
.sidebar__card svg.rotate{
    transform: rotate(180deg);
}
.message__block {
    position: fixed;
    top: 20px;
    left: 50%;
    width: 100%;
    transform: translateX(-50%);
    border-radius: 10px;
    box-shadow: 0 15px 20px rgba(0, 0, 0, 0.3);
    padding: 40px;
    z-index: 999;
}

.message__block h3 {
    text-align: center;
    color: #ffffff;
}

</style>
