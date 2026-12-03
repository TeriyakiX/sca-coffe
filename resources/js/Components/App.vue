<template>
    <RouterView v-slot="{ Component, route }">
        <transition name="page" mode="out-in">
            <component :is="Component" :key="route.path" />
        </transition>
    </RouterView>
</template>
<script setup>
import { RouterView } from 'vue-router'
</script>
<style>
.page-enter-active {
    transition: opacity 0.22s ease, transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
}

.page-leave-active {
    transition: opacity 0.13s ease;
}

.page-enter-from {
    opacity: 0;
    transform: translateY(10px);
}

.page-leave-to {
    opacity: 0;
}

@media (prefers-reduced-motion: reduce) {
    .page-enter-active,
    .page-leave-active {
        transition: none;
    }

    .page-enter-from {
        opacity: 1;
        transform: none;
    }
}
</style>
