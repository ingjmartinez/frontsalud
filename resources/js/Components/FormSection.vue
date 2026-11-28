<script setup>
defineProps({ title: { type: String, default: '' }, description: { type: String, default: '' } });
defineEmits(['submitted']);
</script>

<template>
    <form class="card" @submit.prevent="$emit('submitted')">
        <div class="card-header">
            <h2 class="card-title mb-1">{{ title }}</h2>
            <p v-if="description" class="text-muted mb-0">{{ description }}</p>
        </div>
        <div class="card-body">
            <slot name="form" />
            <div v-if="$slots.actions" class="mt-4"><slot name="actions" /></div>
        </div>
    </form>
</template>
