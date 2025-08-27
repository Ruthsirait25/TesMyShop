<template>
  <div class="mb-3">
    <label v-if="label" class="block text-sm mb-1">{{ label }}</label>
    <input
      :type="type"
      :placeholder="placeholder"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
      class="w-full border rounded p-2"
    />
    <p v-if="error" class="text-red-600 text-xs mt-1">{{ error }}</p>
  </div>
</template>

<script setup>
const props = defineProps({
  modelValue: [String, Number],
  label: String,
  placeholder: String,
  type: { type: String, default: 'text' },
  error: String
});
</script>
