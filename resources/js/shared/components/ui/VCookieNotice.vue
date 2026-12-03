<template>
    <transition name="cookie">
        <div v-if="visible" class="cookie" role="dialog" aria-live="polite" aria-label="Файлы cookie">
            <div class="cookie__body">
                <p class="cookie__text">
                    Мы используем файлы cookie, необходимые для работы сайта, а с вашего согласия также
                    Яндекс Метрику для анализа посещаемости. Подробнее в
                    <RouterLink to="/page/privacy" class="cookie__link">Политике обработки персональных данных</RouterLink>.
                </p>
                <div class="cookie__actions">
                    <button type="button" class="btn btn--sm btn--primary cookie__btn" @click="decide(true)">
                        Принять
                    </button>
                    <button type="button" class="btn btn--sm btn--outline cookie__btn" @click="decide(false)">
                        Отклонить
                    </button>
                </div>
            </div>
        </div>
    </transition>
</template>
<script setup>
import { onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import { loadMetrika, readCookieConsent, saveCookieConsent } from '@/shared/utils/cookieConsent'

const visible = ref(false)

const decide = (accepted) => {
    saveCookieConsent(accepted)
    visible.value = false

    if (accepted) {
        loadMetrika()
    }
}

onMounted(() => {
    const consent = readCookieConsent()

    if (consent === null) {
        visible.value = true

        return
    }

    if (consent === true) {
        loadMetrika()
    }
})
</script>
<style scoped>
.cookie {
    position: fixed;
    left: 16px;
    right: 16px;
    bottom: 16px;
    z-index: 1100;
    display: flex;
    justify-content: center;
    pointer-events: none;
}

.cookie__body {
    pointer-events: auto;
    display: flex;
    align-items: center;
    gap: 24px;
    width: 100%;
    max-width: 1100px;
    padding: 20px 24px;
    background: var(--color-white);
    border: 1px solid rgba(0, 0, 0, 0.08);
    border-radius: var(--radius);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.16);
}

.cookie__text {
    flex: 1 1 auto;
    margin: 0;
    font-size: 14.5px;
    line-height: 1.6;
    color: var(--color-text);
}

.cookie__link {
    color: var(--color-primary);
    text-decoration: underline;
}

.cookie__actions {
    flex: 0 0 auto;
    display: flex;
    gap: 10px;
}

.cookie__btn { min-width: 150px; }

.cookie-enter-active,
.cookie-leave-active { transition: opacity 0.25s ease, transform 0.25s ease; }

.cookie-enter-from,
.cookie-leave-to { opacity: 0; transform: translateY(16px); }

@media (max-width: 900px) {
    .cookie__body { flex-direction: column; align-items: stretch; gap: 16px; padding: 18px 20px; }
    .cookie__actions { flex-direction: column; }
    .cookie__btn { width: 100%; }
}

@media (max-width: 560px) {
    .cookie { left: 10px; right: 10px; bottom: 10px; }
    .cookie__text { font-size: 14px; }
}
</style>
