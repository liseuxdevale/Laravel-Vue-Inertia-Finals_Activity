<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  suppliers: Array,
  product:   { type: Object, default: null }, // null = create mode
})

const isEdit = !!props.product

const form = useForm({
  // Product fields
  supplier_id:        props.product?.supplier_id     ?? '',
  name:               props.product?.name            ?? '',
  description:        props.product?.description     ?? '',
  category:           props.product?.category        ?? '',
  brand:              props.product?.brand           ?? '',
  unit:               props.product?.unit            ?? 'piece',
  price:              props.product?.price           ?? '',
  cost_price:         props.product?.cost_price      ?? '',
  status:             props.product?.status          ?? 'active',
  // Inventory fields
  quantity_on_hand:   props.product?.inventory?.quantity_on_hand  ?? 0,
  quantity_reserved:  props.product?.inventory?.quantity_reserved ?? 0,
  reorder_level:      props.product?.inventory?.reorder_level     ?? 10,
  reorder_quantity:   props.product?.inventory?.reorder_quantity  ?? 50,
  max_stock_level:    props.product?.inventory?.max_stock_level   ?? 500,
  warehouse_location: props.product?.inventory?.warehouse_location ?? '',
  bin_location:       props.product?.inventory?.bin_location       ?? '',
})

function submit() {
  if (isEdit) {
    form.put(route('products.update', props.product.id))
  } else {
    form.post(route('products.store'))
  }
}
</script>

<template>
  <Head :title="isEdit ? 'Edit Product' : 'New Product'" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center gap-3">
        <Link :href="route('products.index')" class="text-gray-400 hover:text-gray-600 transition-colors">
          ← Products
        </Link>
        <span class="text-gray-300">/</span>
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">
          {{ isEdit ? 'Edit Product' : 'New Product' }}
        </h2>
      </div>
    </template>

    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <form @submit.prevent="submit" class="space-y-8">

        <!-- Product Info -->
        <section class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
          <h3 class="text-base font-bold text-gray-700 dark:text-gray-200 mb-5 pb-3 border-b dark:border-gray-700">
            Product Information
          </h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            <div class="sm:col-span-2">
              <label class="form-label">Supplier *</label>
              <select v-model="form.supplier_id" class="input-field"
                      :class="{ 'border-red-400': form.errors.supplier_id }">
                <option value="">Select Supplier</option>
                <option v-for="s in suppliers" :key="s.id" :value="s.id">{{ s.name }}</option>
              </select>
              <p v-if="form.errors.supplier_id" class="form-error">{{ form.errors.supplier_id }}</p>
            </div>

            <div class="sm:col-span-2">
              <label class="form-label">Product Name *</label>
              <input v-model="form.name" type="text" class="input-field"
                     :class="{ 'border-red-400': form.errors.name }" placeholder="e.g. Mechanical Keyboard TKL" />
              <p v-if="form.errors.name" class="form-error">{{ form.errors.name }}</p>
            </div>

            <div class="sm:col-span-2">
              <label class="form-label">Description</label>
              <textarea v-model="form.description" rows="3" class="input-field"
                        placeholder="Product description…"></textarea>
            </div>

            <div>
              <label class="form-label">Category</label>
              <input v-model="form.category" type="text" class="input-field" placeholder="e.g. Peripherals" />
            </div>

            <div>
              <label class="form-label">Brand</label>
              <input v-model="form.brand" type="text" class="input-field" placeholder="e.g. Logitech" />
            </div>

            <div>
              <label class="form-label">Unit *</label>
              <select v-model="form.unit" class="input-field">
                <option value="piece">Piece</option>
                <option value="kg">Kilogram (kg)</option>
                <option value="liter">Liter</option>
                <option value="box">Box</option>
                <option value="set">Set</option>
                <option value="meter">Meter</option>
              </select>
            </div>

            <div>
              <label class="form-label">Status *</label>
              <select v-model="form.status" class="input-field">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                <option value="discontinued">Discontinued</option>
              </select>
            </div>

            <div>
              <label class="form-label">Selling Price (₱) *</label>
              <input v-model="form.price" type="number" step="0.01" min="0" class="input-field"
                     :class="{ 'border-red-400': form.errors.price }" placeholder="0.00" />
              <p v-if="form.errors.price" class="form-error">{{ form.errors.price }}</p>
            </div>

            <div>
              <label class="form-label">Cost Price (₱) *</label>
              <input v-model="form.cost_price" type="number" step="0.01" min="0" class="input-field"
                     :class="{ 'border-red-400': form.errors.cost_price }" placeholder="0.00" />
              <p v-if="form.errors.cost_price" class="form-error">{{ form.errors.cost_price }}</p>
            </div>

          </div>
        </section>

        <!-- Inventory -->
        <section class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
          <h3 class="text-base font-bold text-gray-700 dark:text-gray-200 mb-5 pb-3 border-b dark:border-gray-700">
            Inventory Details
          </h3>
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

            <div>
              <label class="form-label">Quantity On Hand *</label>
              <input v-model="form.quantity_on_hand" type="number" min="0" class="input-field"
                     :class="{ 'border-red-400': form.errors.quantity_on_hand }" />
              <p v-if="form.errors.quantity_on_hand" class="form-error">{{ form.errors.quantity_on_hand }}</p>
            </div>

            <div>
              <label class="form-label">Qty Reserved</label>
              <input v-model="form.quantity_reserved" type="number" min="0" class="input-field" />
            </div>

            <div>
              <label class="form-label">Reorder Level *</label>
              <input v-model="form.reorder_level" type="number" min="0" class="input-field"
                     :class="{ 'border-red-400': form.errors.reorder_level }" />
              <p v-if="form.errors.reorder_level" class="form-error">{{ form.errors.reorder_level }}</p>
            </div>

            <div>
              <label class="form-label">Reorder Quantity *</label>
              <input v-model="form.reorder_quantity" type="number" min="1" class="input-field"
                     :class="{ 'border-red-400': form.errors.reorder_quantity }" />
            </div>

            <div>
              <label class="form-label">Max Stock Level</label>
              <input v-model="form.max_stock_level" type="number" min="1" class="input-field" />
            </div>

            <div>
              <label class="form-label">Warehouse Location</label>
              <input v-model="form.warehouse_location" type="text" class="input-field" placeholder="e.g. WH-A" />
            </div>

            <div>
              <label class="form-label">Bin Location</label>
              <input v-model="form.bin_location" type="text" class="input-field" placeholder="e.g. A-01" />
            </div>

          </div>
        </section>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3">
          <Link :href="route('products.index')" class="btn-ghost">Cancel</Link>
          <button type="submit" :disabled="form.processing" class="btn-primary">
            <span v-if="form.processing">Saving…</span>
            <span v-else>{{ isEdit ? 'Update Product' : 'Create Product' }}</span>
          </button>
        </div>

      </form>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
.form-label  { @apply block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1; }
.form-error  { @apply text-xs text-red-500 mt-1; }
.btn-primary { @apply inline-flex items-center px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 disabled:opacity-60 transition-colors; }
.btn-ghost   { @apply inline-flex items-center px-5 py-2.5 text-gray-600 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors; }
.input-field { @apply w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition-shadow; }
</style>
