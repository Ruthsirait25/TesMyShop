<template>
  <div class="flex min-h-screen">
    <Sidebar />
    <div class="flex-1 flex flex-col">
      <HeaderBar :title="title" />
      <main class="bg-gray-50 min-h-screen">
        <slot name="content" />
      </main>
    </div>
  </div>
</template>

<script setup>
import Sidebar from '@/Components/Sidebar.vue';
import HeaderBar from '@/Components/HeaderBar.vue';
const props = defineProps({ title: String });
</script>
