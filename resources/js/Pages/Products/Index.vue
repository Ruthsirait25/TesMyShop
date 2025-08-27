<template>
  <AppLayout>
    <template #content>
      <div class="p-6">
        <div class="flex justify-between items-center mb-4">
          <h2 class="text-xl font-semibold">Daftar Produk</h2>
          <inertia-link :href="route('products.create')"><UiButton>+ Tambah Produk</UiButton></inertia-link>
        </div>

        <div class="bg-white rounded shadow p-4">
          <table class="w-full">
            <thead>
              <tr>
                <th>Nama Produk</th><th>Tipe</th><th>Kategori</th><th>Harga</th><th>Waktu Dibuat</th><th>Status</th><th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="prod in products" :key="prod._id">
                <td>{{ prod.name }} <div class="text-xs text-gray-500">{{ prod.sku }}</div></td>
                <td>{{ prod.type }}</td>
                <td>{{ (categories.find(c => c._id === prod.category_id) || {}).name }}</td>
                <td>Rp {{ prod.price }} </td>
                <td>{{ new Date(prod.created_at).toLocaleDateString() }}</td>
                <td>
                  <input type="checkbox" :checked="prod.status" @change="toggle(prod)" />
                </td>
                <td>
                  <inertia-link :href="route('products.edit', prod._id)">Edit</inertia-link>
                  <button @click="confirmDelete(prod)">Hapus</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <UiModalConfirm :show="showModal" @cancel="showModal = false" @confirm="doDelete">
          <template #title>Yakin ingin menghapus produk ?</template>
          <template #body>Setelah dihapus, produk ini tidak bisa dikembalikan. Pastikan kamu yakin sebelum melanjutkan.</template>
        </UiModalConfirm>
      </div>
    </template>
  </AppLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import AppLayout from '@/Layouts/AppLayout.vue';
import UiButton from '@/Components/UiButton.vue';
import UiModalConfirm from '@/Components/UiModalConfirm.vue';

const props = defineProps({
  products: Array,
  categories: Array,
  pagination: Object
});

const showModal = ref(false);
const toDelete = ref(null);

function confirmDelete(prod){
  toDelete.value = prod;
  showModal.value = true;
}
function doDelete(){
  showModal.value = false;
  Inertia.delete(route('products.destroy', toDelete.value._id));
}

function toggle(prod){
  Inertia.post(route('products.toggleStatus', prod._id))
    .then(() => {
      // optional: reload
      Inertia.reload();
    });
}
</script>
