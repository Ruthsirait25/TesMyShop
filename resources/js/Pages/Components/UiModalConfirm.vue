<template>
  <div class="fixed inset-0 flex items-end sm:items-center justify-center bg-black/40 z-50" v-if="show">
    <div class="bg-white rounded-lg w-11/12 sm:w-1/3 p-6">
      <h3 class="text-lg font-semibold mb-2"><slot name="title">Confirm</slot></h3>
      <div class="mb-4"><slot name="body">Are you sure?</slot></div>
      <div class="flex justify-end gap-2">
        <button class="px-4 py-2 rounded border" @click="$emit('cancel')">Batal</button>
        <button class="px-4 py-2 rounded bg-red-600 text-white" @click="$emit('confirm')">Hapus</button>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({ show: Boolean });
</script>
