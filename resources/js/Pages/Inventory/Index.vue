<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const props = defineProps({
  inventories: Object,
  stats:       Object,
  filters:     Object,
})

const search = ref(props.filters?.search ?? '')
const stock  = ref(props.filters?.stock  ?? '')

function applyFilters() {
  router.get(route('inventory.index'), {
    search: search.value || undefined,
    stock:  stock.value  || undefined,
  }, { preserveState: true, replace: true })
}

// Restock modal state
const restockModal = ref(false)
const restockTarget = ref(null)
const restockForm  = useForm({ quantity: 1, operation: 'add' })

function openRestock(inv) {
  restockTarget.value = inv
  restockForm.quantity  = inv.reorder_quantity
  restockForm.operation = 'add'
  restockModal.value    = true
}

function submitRestock() {
  restockForm.patch(route('inventory.restock', restockTarget.value.id), {
    onSuccess: () => { restockModal.value = false }
  })
}

const stockBadge = (inv) => {
  const avail = inv.quantity_on_hand - inv.quantity_reserved
  if (avail <= 0)               return { label: 'Out of Stock',  cls: 'badge-error' }
  if (avail <= inv.reorder_level) return { label: 'Low Stock',   cls: 'badge-warning' }
  return                               { label: 'In Stock',      cls: 'badge-success' }
}

const flash = computed(() => usePage().props.flash)
</script>

<template>
  <Head title="Inventory" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-bold text-gray-800 dark:text-black-200">Inventory</h2>
    </template>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

      <!-- Flash -->
      <div v-if="flash?.success"
           class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
        {{ flash.success }}
      </div>

      <!-- Stats cards -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="stat-card border-indigo-500">
          <p class="stat-label">Total SKUs</p>
          <p class="stat-value text-indigo-600">{{ stats.total }}</p>
        </div>
        <div class="stat-card border-amber-500">
          <p class="stat-label">Low Stock</p>
          <p class="stat-value text-amber-600">{{ stats.low_stock }}</p>
        </div>
        <div class="stat-card border-red-500">
          <p class="stat-label">Out of Stock</p>
          <p class="stat-value text-red-500">{{ stats.out_of_stock }}</p>
        </div>
      </div>

      <!-- Filters -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-5 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
          <input v-model="search" @keyup.enter="applyFilters" type="text"
                 placeholder="Search product name…" class="input-field" />
        </div>
        <select v-model="stock" class="input-field w-40">
          <option value="">All Stock</option>
          <option value="in">In Stock</option>
          <option value="low">Low Stock</option>
          <option value="out">Out of Stock</option>
        </select>
        <button @click="applyFilters" class="btn-primary text-sm">Filter</button>
        <button @click="search=''; stock=''; router.get(route('inventory.index'))"
                class="btn-ghost text-sm">Reset</button>
      </div>

      <!-- Table -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow overflow-x-auto">
        <table class="w-full text-sm min-w-[760px]">
          <thead class="bg-gray-50 dark:bg-gray-700 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
            <tr>
              <th class="px-5 py-3 text-left">Product</th>
              <th class="px-5 py-3 text-left">Supplier</th>
              <th class="px-5 py-3 text-center">On Hand</th>
              <th class="px-5 py-3 text-center">Reserved</th>
              <th class="px-5 py-3 text-center">Available</th>
              <th class="px-5 py-3 text-center">Reorder At</th>
              <th class="px-5 py-3 text-center">Status</th>
              <th class="px-5 py-3 text-center">Location</th>
              <th class="px-5 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            <tr v-for="inv in inventories.data" :key="inv.id"
                class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
              <td class="px-5 py-3">
                <p class="font-semibold text-gray-800 dark:text-gray-100 line-clamp-1">
                  {{ inv.product?.name }}
                </p>
                <p class="text-xs text-gray-400 font-mono">{{ inv.product?.sku }}</p>
              </td>
              <td class="px-5 py-3 text-gray-500 dark:text-gray-400 text-xs">
                {{ inv.product?.supplier?.name }}
              </td>
              <td class="px-5 py-3 text-center font-bold text-gray-700 dark:text-gray-300">
                {{ inv.quantity_on_hand }}
              </td>
              <td class="px-5 py-3 text-center text-amber-600 font-semibold">
                {{ inv.quantity_reserved }}
              </td>
              <td class="px-5 py-3 text-center">
                <span :class="[
                  'font-extrabold text-base',
                  (inv.quantity_on_hand - inv.quantity_reserved) <= 0 ? 'text-red-500' :
                  (inv.quantity_on_hand - inv.quantity_reserved) <= inv.reorder_level ? 'text-amber-500' :
                  'text-emerald-600'
                ]">
                  {{ inv.quantity_on_hand - inv.quantity_reserved }}
                </span>
              </td>
              <td class="px-5 py-3 text-center text-gray-500">{{ inv.reorder_level }}</td>
              <td class="px-5 py-3 text-center">
                <span :class="['badge text-xs', stockBadge(inv).cls]">
                  {{ stockBadge(inv).label }}
                </span>
              </td>
              <td class="px-5 py-3 text-center text-xs font-mono text-gray-500">
                {{ inv.warehouse_location }} {{ inv.bin_location }}
              </td>
              <td class="px-5 py-3 text-right">
                <button @click="openRestock(inv)" class="text-xs px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 font-semibold transition-colors">
                  Restock
                </button>
              </td>
            </tr>
            <tr v-if="!inventories.data.length">
              <td colspan="9" class="px-5 py-12 text-center text-gray-400">No inventory records found.</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="inventories.last_page > 1" class="flex justify-center gap-1 flex-wrap">
        <Link v-for="link in inventories.links" :key="link.label"
              :href="link.url || '#'"
              :class="['pagination-btn', link.active ? 'active' : '', !link.url ? 'disabled' : '']">
          {{ link.label }}
        </Link>
      </div>

    </div>

    <!-- Restock Modal -->
    <Teleport to="body">
      <div v-if="restockModal"
           class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-6 w-full max-w-sm mx-4">
          <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-1">Restock Product</h3>
          <p class="text-sm text-gray-500 mb-5">{{ restockTarget?.product?.name }}</p>

          <div class="space-y-4">
            <div>
              <label class="form-label">Operation</label>
              <select v-model="restockForm.operation" class="input-field">
                <option value="add">Add to stock</option>
                <option value="subtract">Remove from stock</option>
                <option value="set">Set exact quantity</option>
              </select>
            </div>
            <div>
              <label class="form-label">Quantity</label>
              <input v-model="restockForm.quantity" type="number" min="1" class="input-field" />
            </div>
          </div>

          <div class="flex gap-3 mt-6">
            <button @click="restockModal = false" class="btn-ghost flex-1">Cancel</button>
            <button @click="submitRestock" :disabled="restockForm.processing"
                    class="btn-primary flex-1">
              {{ restockForm.processing ? 'Saving…' : 'Confirm' }}
            </button>
          </div>
        </div>
      </div>
    </Teleport>

  </AuthenticatedLayout>
</template>

<style scoped>
.stat-card    { @apply bg-white dark:bg-gray-800 rounded-2xl shadow p-5 border-l-4; }
.stat-label   { @apply text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1; }
.stat-value   { @apply text-3xl font-extrabold; }
.badge        { @apply inline-block px-2 py-0.5 rounded-full font-semibold; }
.badge-success { @apply bg-emerald-100 text-emerald-800; }
.badge-warning { @apply bg-amber-100 text-amber-800; }
.badge-error   { @apply bg-red-100 text-red-800; }
.btn-primary  { @apply inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 disabled:opacity-60 transition-colors; }
.btn-ghost    { @apply inline-flex items-center justify-center px-4 py-2 text-gray-600 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors; }
.form-label   { @apply block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1; }
.input-field  { @apply w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500; }
.pagination-btn { @apply px-3 py-1.5 text-sm rounded-lg border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 transition-colors; }
.pagination-btn.active   { @apply bg-indigo-600 text-white border-indigo-600; }
.pagination-btn.disabled { @apply opacity-40 pointer-events-none; }
</style>
