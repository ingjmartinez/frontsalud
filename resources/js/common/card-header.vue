<script setup>
import { onMounted, useId } from 'vue';
import Prism from 'prismjs';
defineProps({ title: { type: String, default: '' } });
const id = useId();
function toggleCode(event) {
    const card = event.target.closest('.card');
    card?.querySelector('.live-preview')?.classList.toggle('d-none', event.target.checked);
    card?.querySelector('.code-view')?.classList.toggle('d-none', !event.target.checked);
    if (event.target.checked && card) Prism.highlightAllUnder(card);
}
onMounted(() => Prism.highlightAll());
</script>
<template>
    <BCardHeader class="align-items-center d-flex">
        <BCardTitle class="mb-0 flex-grow-1">{{ title }}</BCardTitle>
        <div class="form-check form-switch form-switch-right form-switch-md">
            <label :for="id" class="form-label text-muted">Ver c?digo</label>
            <input :id="id" class="form-check-input code-switcher" type="checkbox" @change="toggleCode">
        </div>
    </BCardHeader>
</template>
