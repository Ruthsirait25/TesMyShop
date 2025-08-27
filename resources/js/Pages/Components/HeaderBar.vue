<template>
  <header class="h-16 flex items-center justify-between px-6 bg-white border-b">
    <div class="flex items-center gap-4">
      <button @click="$emit('toggleSidebar')" class="p-2">☰</button>
      <h1 class="text-lg font-semibold" v-if="title">{{ title }}</h1>
    </div>
    <div class="flex items-center gap-4">
      <div class="text-sm">Starter Package</div>
      <img src="/avatar.png" class="w-8 h-8 rounded-full" />
    </div>
  </header>
</template>

<script setup>
const props = defineProps({ title: String });
</script>
