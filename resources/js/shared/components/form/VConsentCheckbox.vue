<template>
    <label class="consent">
        <input
            type="checkbox"
            :checked="modelValue"
            required
            class="consent__input"
            @change="$emit('update:modelValue', $event.target.checked)"
        />
        <span class="consent__text">
            Даю согласие на обработку персональных данных на условиях
            <RouterLink to="/page/consent" target="_blank" class="consent__link">Согласия</RouterLink>
            и подтверждаю, что ознакомлен с
            <RouterLink to="/page/privacy" target="_blank" class="consent__link">Политикой обработки персональных данных</RouterLink>.
        </span>
    </label>
</template>
<script setup>
import { RouterLink } from 'vue-router'

defineProps({
    modelValue: { type: Boolean, default: false },
})

defineEmits(['update:modelValue'])
</script>
<style scoped>
.consent {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-top: 22px;
    font-size: 14px;
    line-height: 1.55;
    color: rgba(26, 26, 26, 0.7);
    cursor: pointer;
}

.consent__input {
    margin-top: 3px;
    flex-shrink: 0;
}

.consent__link {
    color: var(--color-primary);
    text-decoration: underline;
}
</style>
