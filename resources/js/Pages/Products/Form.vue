<template>
  <AppLayout>
    <template #content>
      <div class="p-6">
        <h2 class="text-xl font-semibold mb-4">{{ mode === 'create' ? 'Tambah Produk' : 'Edit Produk' }}</h2>

        <form @submit.prevent="submit">
          <UiInput v-model="form.name" label="Nama Produk" :error="errors.name" />
          <UiInput v-model="form.sku" label="SKU" :error="errors.sku" />
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block mb-1">Kategori</label>
              <select v-model="form.category_id" class="w-full border p-2">
                <option value="">Pilih kategori</option>
                <option v-for="c in categories" :key="c._id" :value="c._id">{{ c.name }}</option>
              </select>
              <p v-if="errors.category_id" class="text-red-600 text-xs mt-1">{{ errors.category_id }}</p>
            </div>
            <UiInput v-model="form.stock" label="Stok" type="number" :error="errors.stock" />
          </div>

          <div class="grid grid-cols-3 gap-4">
            <UiInput v-model="form.cost_price" label="Harga Modal" type="number" :error="errors.cost_price" />
            <UiInput v-model="form.price" label="Harga Jual" type="number" :error="errors.price" />
            <UiInput v-model="form.price_special" label="Harga Spesial" type="number" :error="errors.price_special" />
          </div>

          <div class="mt-4 flex gap-2">
            <UiButton type="submit" variant="primary">{{ mode === 'create' ? 'Tambah Produk' : 'Simpan Perubahan' }}</UiButton>
            <inertia-link :href="route('products.index')"><UiButton variant="secondary">Kembali</UiButton></inertia-link>
          </div>
        </form>
      </div>
    </template>
  </AppLayout>
</template>

<script setup>
import { reactive, toRefs } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import AppLayout from '@/Layouts/AppLayout.vue';
import UiInput from '@/Components/UiInput.vue';
import UiButton from '@/Components/UiButton.vue';

const props = defineProps({
  product: Object,
  categories: Array,
  mode: String
});

const form = reactive({
  name: props.product?.name ?? '',
  sku: props.product?.sku ?? '',
  category_id: props.product?.category_id ?? '',
  stock: props.product?.stock ?? 0,
  cost_price: props.product?.cost_price ?? 0,
  price: props.product?.price ?? 0,
  price_special: props.product?.price_special ?? null,
  type: props.product?.type ?? 'Fisik',
  status: props.product?.status ?? true,
});

const errors = reactive({});

function submit(){
  // front-end validation
  errors.name = form.name ? null : 'Nama produk wajib diisi';
  errors.category_id = form.category_id ? null : 'Kategori wajib dipilih';
  errors.stock = Number.isInteger(Number(form.stock)) ? null : 'Stok harus berupa angka';
  errors.price = form.price >= 0 ? null : 'Harga harus bernilai >= 0';

  const hasError = Object.values(errors).some(v => v);
  if(hasError) return;

  if (props.mode === 'create') {
    Inertia.post(route('products.store'), form);
  } else {
    Inertia.put(route('products.update', props.product._id), form);
  }
}
</script>
