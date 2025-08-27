<template>
  <button :class="btnClass" @click="$emit('click', $event)" :disabled="disabled">
    <slot />
  </button>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  variant: { type: String, default: 'primary' },
  disabled: { type: Boolean, default: false }
});

const btnClass = computed(() => {
  const base = 'px-4 py-2 rounded-lg text-sm shadow-sm';
  if (props.variant === 'primary') return base + ' bg-indigo-600 text-white';
  if (props.variant === 'secondary') return base + ' bg-gray-100 text-gray-700';
  return base;
});
</script>
