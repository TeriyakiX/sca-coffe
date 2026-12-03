<template>
    <div class="load-error" role="alert">
        <div class="load-error__inner">
            <p class="load-error__text">
                Не удалось загрузить содержимое страницы. Проверьте соединение и попробуйте снова.
            </p>
            <button type="button" class="btn btn--sm btn--primary" :disabled="retrying" @click="retry">
                {{ retrying ? 'Загружаем…' : 'Повторить' }}
            </button>
        </div>
    </div>
</template>
<script setup>
import { ref } from 'vue'

const props = defineProps({
    onRetry: { type: Function, required: true },
})

const retrying = ref(false)

const retry = async () => {
    retrying.value = true

    try {
        await props.onRetry()
    } finally {
        retrying.value = false
    }
}
</script>
<style scoped>
.load-error {
    padding: 128px 16px 0;
}

.load-error__inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    max-width: 1100px;
    margin: 0 auto;
    padding: 20px 24px;
    background: var(--color-white);
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-left: 3px solid var(--color-error, #C0392B);
    border-radius: var(--radius);
}

.load-error__text {
    margin: 0;
    font-size: 15px;
    line-height: 1.6;
    color: var(--color-text);
}

@media (max-width: 680px) {
    .load-error { padding-top: 96px; }
    .load-error__inner { flex-direction: column; align-items: stretch; padding: 18px 20px; }
    .load-error__inner .btn { width: 100%; }
}
</style>
