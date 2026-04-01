<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { computed } from 'vue'

const props = defineProps({ product: Object })

const inventory = computed(() => props.product.inventory)
const supplier  = computed(() => props.product.supplier)

const available = computed(() =>
  inventory.value
    ? inventory.value.quantity_on_hand - inventory.value.quantity_reserved
    : 0
)

const stockStatus = computed(() => {
  if (!inventory.value) return { label: 'No Data',     color: 'gray' }
  if (available.value <= 0) return { label: 'Out of Stock', color: 'red' }
  if (available.value <= inventory.value.reorder_level)
    return { label: 'Low Stock', color: 'amber' }
  return { label: 'In Stock', color: 'emerald' }
})

const margin = computed(() => {
  const p = parseFloat(props.product.price)
  const c = parseFloat(props.product.cost_price)
  if (!p) return 0
  return ((( p - c) / p) * 100).toFixed(1)
})

function destroy() {
  if (!confirm(`Delete "${props.product.name}"?`)) return
  router.delete(route('products.destroy', props.product.id))
}
</script>

<template>
  <Head :title="product.name" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3 text-sm">
          <Link :href="route('products.index')" class="text-gray-400 hover:text-gray-600">← Products</Link>
          <span class="text-gray-300">/</span>
          <span class="font-semibold text-gray-700 dark:text-gray-200">{{ product.name }}</span>
        </div>
        <div class="flex gap-2">
          <Link :href="route('products.edit', product.id)" class="btn-secondary text-sm">Edit</Link>
          <button @click="destroy" class="btn-danger text-sm">Delete</button>
        </div>
      </div>
    </template>

    <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
          <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
            <div class="flex items-start justify-between mb-4">
              <div>
                <span :class="[
                  'inline-block px-2.5 py-1 rounded-full text-xs font-bold mb-2',
                  stockStatus.color === 'emerald' ? 'bg-emerald-100 text-emerald-800' :
                  stockStatus.color === 'amber'   ? 'bg-amber-100 text-amber-800' :
                  stockStatus.color === 'red'     ? 'bg-red-100 text-red-800' :
                                                    'bg-gray-100 text-gray-600'
                ]">{{ stockStatus.label }}</span>
                <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ product.name }}</h1>
                <p class="text-sm text-gray-400 mt-1">SKU: {{ product.sku }} · {{ product.brand }}</p>
              </div>
              <span :class="[
                'text-xs font-medium px-2 py-1 rounded',
                product.status === 'active' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-100 text-gray-500'
              ]">{{ product.status }}</span>
            </div>

            <p v-if="product.description" class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
              {{ product.description }}
            </p>
            <p v-else class="text-sm text-gray-400 italic">No description.</p>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-5 border-t dark:border-gray-700">
              <div>
                <p class="text-xs text-gray-400 mb-1">Category</p>
                <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ product.category || '—' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-400 mb-1">Unit</p>
                <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ product.unit }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-400 mb-1">Selling Price</p>
                <p class="text-sm font-extrabold text-indigo-600">
                  ₱{{ parseFloat(product.price).toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}
                </p>
              </div>
              <div>
                <p class="text-xs text-gray-400 mb-1">Cost / Margin</p>
                <p class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                  ₱{{ parseFloat(product.cost_price).toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}
                  <span class="text-emerald-500 ml-1">{{ margin }}%</span>
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Sidebar: Supplier + Inventory -->
        <div class="space-y-6">

          <!-- Supplier card -->
          <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-5">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Supplier</h3>
            <p class="font-bold text-gray-800 dark:text-gray-100">{{ supplier?.name }}</p>
            <p class="text-sm text-gray-500 mt-1">{{ supplier?.contact_person }}</p>
            <p class="text-sm text-gray-500">{{ supplier?.email }}</p>
            <p class="text-sm text-gray-500">{{ supplier?.phone }}</p>
            <p class="text-sm text-gray-400 mt-2">{{ supplier?.city }}, {{ supplier?.country }}</p>
            <Link :href="route('suppliers.show', supplier?.id)"
                  class="text-xs text-indigo-500 hover:underline mt-3 inline-block">
              View Supplier →
            </Link>
          </div>

          <!-- Inventory card -->
          <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-5" v-if="inventory">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Inventory</h3>
            <ul class="space-y-2.5 text-sm">
              <li class="flex justify-between">
                <span class="text-gray-500">On Hand</span>
                <span class="font-bold text-gray-800 dark:text-gray-100">{{ inventory.quantity_on_hand }}</span>
              </li>
              <li class="flex justify-between">
                <span class="text-gray-500">Reserved</span>
                <span class="font-semibold text-amber-600">{{ inventory.quantity_reserved }}</span>
              </li>
              <li class="flex justify-between border-t dark:border-gray-700 pt-2">
                <span class="text-gray-500 font-medium">Available</span>
                <span :class="['font-extrabold', available <= 0 ? 'text-red-500' : 'text-emerald-600']">
                  {{ available }}
                </span>
              </li>
              <li class="flex justify-between">
                <span class="text-gray-500">Reorder At</span>
                <span class="font-semibold text-gray-700 dark:text-gray-300">{{ inventory.reorder_level }}</span>
              </li>
              <li class="flex justify-between">
                <span class="text-gray-500">Reorder Qty</span>
                <span class="font-semibold text-gray-700 dark:text-gray-300">{{ inventory.reorder_quantity }}</span>
              </li>
              <li class="flex justify-between">
                <span class="text-gray-500">Location</span>
                <span class="font-semibold text-gray-700 dark:text-gray-300">
                  {{ inventory.warehouse_location }} {{ inventory.bin_location }}
                </span>
              </li>
            </ul>
          </div>

        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
.btn-secondary { @apply inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors; }
.btn-danger    { @apply inline-flex items-center px-4 py-2 text-red-600 text-sm font-medium rounded-lg hover:bg-red-50 transition-colors; }
</style>
