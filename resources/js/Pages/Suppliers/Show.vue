<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router } from '@inertiajs/vue3'

const props = defineProps({ supplier: Object })

function destroy() {
  if (!confirm(`Delete supplier "${props.supplier.name}"?`)) return
  router.delete(route('suppliers.destroy', props.supplier.id))
}

const stockLabel = (inv) => {
  if (!inv) return { label: 'No Data', cls: 'bg-gray-100 text-gray-500' }
  const avail = inv.quantity_on_hand - inv.quantity_reserved
  if (avail <= 0)                  return { label: 'Out',      cls: 'bg-red-100 text-red-700' }
  if (avail <= inv.reorder_level)  return { label: 'Low',      cls: 'bg-amber-100 text-amber-700' }
  return                                  { label: 'In Stock', cls: 'bg-emerald-100 text-emerald-700' }
}
</script>

<template>
  <Head :title="supplier.name" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <div class="flex items-center gap-3 text-sm">
          <Link :href="route('suppliers.index')" class="text-gray-400 hover:text-gray-600">← Suppliers</Link>
          <span class="text-gray-300">/</span>
          <span class="font-bold text-gray-700 dark:text-gray-200">{{ supplier.name }}</span>
        </div>
        <div class="flex gap-2">
          <Link :href="route('suppliers.edit', supplier.id)" class="btn-secondary text-sm">Edit</Link>
          <button @click="destroy" class="btn-danger text-sm">Delete</button>
        </div>
      </div>
    </template>

    <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

      <!-- Supplier details -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6">
        <div class="flex items-start justify-between mb-5">
          <div>
            <h1 class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ supplier.name }}</h1>
            <p class="text-sm text-gray-400 mt-1">{{ supplier.city }}, {{ supplier.country }}</p>
          </div>
          <span :class="[
            'text-xs font-bold px-2.5 py-1 rounded-full',
            supplier.status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-500'
          ]">{{ supplier.status }}</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
          <div>
            <p class="text-xs text-gray-400 mb-1">Email</p>
            <p class="font-medium text-gray-700 dark:text-gray-200 break-all">{{ supplier.email }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-400 mb-1">Phone</p>
            <p class="font-medium text-gray-700 dark:text-gray-200">{{ supplier.phone || '—' }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-400 mb-1">Contact Person</p>
            <p class="font-medium text-gray-700 dark:text-gray-200">{{ supplier.contact_person || '—' }}</p>
          </div>
          <div>
            <p class="text-xs text-gray-400 mb-1">Products</p>
            <p class="font-extrabold text-indigo-600">{{ supplier.products_count }}</p>
          </div>
        </div>

        <div v-if="supplier.address" class="mt-4 pt-4 border-t dark:border-gray-700">
          <p class="text-xs text-gray-400 mb-1">Address</p>
          <p class="text-sm text-gray-600 dark:text-gray-300">{{ supplier.address }}</p>
        </div>

        <div v-if="supplier.notes" class="mt-4 pt-4 border-t dark:border-gray-700">
          <p class="text-xs text-gray-400 mb-1">Notes</p>
          <p class="text-sm text-gray-600 dark:text-gray-300">{{ supplier.notes }}</p>
        </div>
      </div>

      <!-- Products from this supplier -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow overflow-hidden">
        <div class="px-6 py-4 border-b dark:border-gray-700 flex items-center justify-between">
          <h3 class="font-bold text-gray-700 dark:text-gray-200">Products ({{ supplier.products?.length ?? 0 }})</h3>
          <Link :href="route('products.create')" class="text-xs text-indigo-500 hover:underline">+ Add Product</Link>
        </div>
        <table class="w-full text-sm">
          <thead class="bg-gray-50 dark:bg-gray-700 text-xs text-gray-500 uppercase tracking-wider">
            <tr>
              <th class="px-5 py-3 text-left">Product</th>
              <th class="px-5 py-3 text-left">SKU</th>
              <th class="px-5 py-3 text-right">Price</th>
              <th class="px-5 py-3 text-center">Stock</th>
              <th class="px-5 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            <tr v-for="p in supplier.products" :key="p.id"
                class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
              <td class="px-5 py-3 font-medium text-gray-800 dark:text-gray-100">{{ p.name }}</td>
              <td class="px-5 py-3 text-gray-400 text-xs font-mono">{{ p.sku }}</td>
              <td class="px-5 py-3 text-right text-indigo-600 font-bold">
                ₱{{ parseFloat(p.price).toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}
              </td>
              <td class="px-5 py-3 text-center">
                <span :class="['text-xs font-semibold px-2 py-0.5 rounded-full', stockLabel(p.inventory).cls]">
                  {{ stockLabel(p.inventory).label }}
                  <template v-if="p.inventory">
                    ({{ p.inventory.quantity_on_hand - p.inventory.quantity_reserved }})
                  </template>
                </span>
              </td>
              <td class="px-5 py-3 text-right">
                <Link :href="route('products.show', p.id)"
                      class="text-xs text-indigo-500 hover:underline">View</Link>
              </td>
            </tr>
            <tr v-if="!supplier.products?.length">
              <td colspan="5" class="px-5 py-8 text-center text-gray-400">No products yet.</td>
            </tr>
          </tbody>
        </table>
      </div>

    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
.btn-secondary { @apply inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors; }
.btn-danger    { @apply inline-flex items-center px-4 py-2 text-red-500 text-sm font-medium rounded-lg hover:bg-red-50 transition-colors; }
</style>
