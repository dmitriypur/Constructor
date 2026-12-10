<template>
    <div class="send__form">
        <p v-if="!isMobile" class="send__form-title">Ваша дверь готова!</p>
        <p class="list__title">Укажите контакты, чтобы открыть комплектацию и скачать PDF.</p>
        <form id="form-construct" novalidate @submit.prevent="submit">
            <div class="form-control" :class="{ 'error-inp': phoneError }">
                <input id="phone" type="tel" name="phone" autocomplete="tel" aria-label="Телефон"
                       v-mask="'+7 (###) ###-##-##'" :value="contacts.phone"
                       :aria-invalid="Boolean(phoneError)" aria-describedby="phone-error"
                       @input="$emit('change', 'phone', $event.target.value)">
                <label v-if="!contacts.phone" class="placeholder" for="phone">+7 (___) ___-__-__</label>
                <p v-if="phoneError" id="phone-error" class="error__message">{{ phoneError }}</p>
            </div>
            <div class="form-control" :class="{ 'error-inp': nameError }">
                <input id="name" type="text" name="name" maxlength="255" autocomplete="name" aria-label="Имя"
                       :value="contacts.name" :aria-invalid="Boolean(nameError)" aria-describedby="name-error"
                       @input="$emit('change', 'name', $event.target.value)">
                <label v-if="!contacts.name" class="placeholder" for="name">Имя</label>
                <p v-if="nameError" id="name-error" class="error__message">{{ nameError }}</p>
            </div>
            <div class="form-control" :class="{ 'error-inp': emailError }">
                <input id="email" type="email" name="email" maxlength="254" autocomplete="email" aria-label="E-mail"
                       :value="contacts.email" :aria-invalid="Boolean(emailError)" aria-describedby="email-error"
                       @input="$emit('change', 'email', $event.target.value)">
                <label v-if="!contacts.email" class="placeholder" for="email">e-mail</label>
                <p v-if="emailError" id="email-error" class="error__message">{{ emailError }}</p>
            </div>
            <div class="form-control">
                <input id="agree" type="checkbox" name="agree" :checked="contacts.agree"
                       @change="$emit('change', 'agree', $event.target.checked)">
                <label class="checkbox" for="agree">Добавить мои контакты в комплектацию и PDF</label>
                <p v-if="v$.contacts.agree.$error" class="error__message">Подтвердите добавление контактов</p>
            </div>
            <button type="submit" class="btn btn-green" :disabled="!ready">Посмотреть комплектацию</button>
        </form>
    </div>
</template>

<script>
import { useVuelidate } from '@vuelidate/core';
import { email, helpers, required, sameAs } from '@vuelidate/validators';
import { mask } from 'vue-the-mask';

export default {
    props: { contacts: { type: Object, required: true }, ready: Boolean, isMobile: Boolean },
    emits: ['change', 'configure'],
    directives: { mask },
    setup() {
        return { v$: useVuelidate() };
    },
    validations() {
        return {
            contacts: {
                phone: { required, complete: helpers.regex(/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/) },
                name: { required, letters: helpers.regex(/^\p{L}[\p{L}\p{M} '’‑-]*$/u) },
                email: { required, email },
                agree: { confirmed: sameAs(true) },
            },
        };
    },
    computed: {
        phoneError() {
            const field = this.v$.contacts.phone;
            if (!field.$error) return '';
            return field.required.$invalid ? 'Введите телефон' : 'Введите телефон полностью';
        },
        nameError() {
            const field = this.v$.contacts.name;
            if (!field.$error) return '';
            return field.required.$invalid ? 'Введите имя' : 'Введите имя буквами';
        },
        emailError() {
            const field = this.v$.contacts.email;
            if (!field.$error) return '';
            return field.required.$invalid ? 'Введите E-mail' : 'Введите правильный E-mail';
        },
    },
    methods: {
        async submit() {
            if (!this.ready || !await this.v$.$validate()) return;

            const { name, phone, email } = this.contacts;
            this.$emit('configure', { name: name.trim(), phone, email: email.trim() });
        },
    },
};
</script>

<style scoped>
.error__message {
    color: #d23123;
    font-size: 12px;
    margin-top: 5px;
}

.form-control.error-inp input {
    border-color: #d23123;
}

.error-inp .placeholder {
    top: 26px;
}

.btn-green {
    width: auto;
    max-width: 100%;
    height: auto;
    min-height: 50px;
    padding: 8px 14px;
}

.btn-green:disabled {
    opacity: 0.6;
    cursor: default;
}

@media (max-width: 991.98px) {
    .btn-green {
        width: 100%;
        min-height: 35px;
    }

    .error-inp .placeholder {
        top: 16.5px;
    }
}
</style>
