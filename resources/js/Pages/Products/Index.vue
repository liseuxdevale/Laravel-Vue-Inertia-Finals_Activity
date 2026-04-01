<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const props = defineProps({
  products:   Object,
  categories: Array,
  filters:    Object,
})

const search   = ref(props.filters?.search ?? '')
const category = ref(props.filters?.category ?? '')
const status   = ref(props.filters?.status ?? '')

function applyFilters() {
  router.get(route('products.index'), {
    search:   search.value   || undefined,
    category: category.value || undefined,
    status:   status.value   || undefined,
  }, { preserveState: true, replace: true })
}

function resetFilters() {
  search.value = ''; category.value = ''; status.value = ''
  router.get(route('products.index'))
}

function destroy(id, name) {
  if (!confirm(`Delete product "${name}"?`)) return
  router.delete(route('products.destroy', id))
}

const stockBadge = (inv) => {
  if (!inv) return { label: 'No Stock Data', cls: 'badge-ghost' }
  const avail = inv.quantity_on_hand - inv.quantity_reserved
  if (avail <= 0)               return { label: 'Out of Stock',  cls: 'badge-error' }
  if (avail <= inv.reorder_level) return { label: 'Low Stock',   cls: 'badge-warning' }
  return                               { label: 'In Stock',      cls: 'badge-success' }
}

const flash = computed(() => usePage().props.flash)
</script>

<template>
  <Head title="Products" />
  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-800 dark:text-black-200">Products</h2>
        <Link :href="route('products.create')"
              class="btn-primary">
          + New Product
        </Link>
      </div>
    </template>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

      <!-- Flash -->
      <div v-if="flash?.success"
           class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
        {{ flash.success }}
      </div>

      <!-- Filters -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-5">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
          <input v-model="search" @keyup.enter="applyFilters"
                 type="text" placeholder="Search name, SKU, category…"
                 class="input-field col-span-2" />

          <select v-model="category" class="input-field">
            <option value="">All Categories</option>
            <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
          </select>

          <select v-model="status" class="input-field">
            <option value="">All Statuses</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
            <option value="discontinued">Discontinued</option>
          </select>
        </div>
        <div class="flex gap-2 mt-3">
          <button @click="applyFilters" class="btn-primary text-sm">Apply</button>
          <button @click="resetFilters" class="btn-ghost text-sm">Reset</button>
        </div>
      </div>

      <!-- Grid -->
      <div v-if="products.data.length > 0"
           class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
        <div v-for="product in products.data" :key="product.id"
             class="bg-white dark:bg-gray-800 rounded-2xl shadow hover:shadow-lg transition-shadow overflow-hidden group">

          <!-- Colour bar by category -->
          <div class="h-1.5 w-full"
               :style="{ background: categoryColor(product.category) }"></div>

          <div class="p-5">
            <div class="flex items-start justify-between mb-2">
              <span :class="['badge text-xs font-semibold', stockBadge(product.inventory).cls]">
                {{ stockBadge(product.inventory).label }}
              </span>
              <span class="text-xs text-gray-400">{{ product.sku }}</span>
            </div>

            <h3 class="font-bold text-gray-800 dark:text-gray-100 leading-snug mb-1 line-clamp-2">
              {{ product.name }}
            </h3>

            <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">
              {{ product.brand }} · {{ product.category }}
            </p>

            <div class="flex items-center justify-between mb-4">
              <span class="text-lg font-extrabold text-indigo-600 dark:text-indigo-400">
                ₱{{ Number(product.price).toLocaleString('en-PH', { minimumFractionDigits: 2 }) }}
              </span>
              <span class="text-xs text-gray-400">
                Stock: {{ product.inventory
                  ? (product.inventory.quantity_on_hand - product.inventory.quantity_reserved)
                  : '—' }} {{ product.unit }}
              </span>
            </div>

            <p class="text-xs text-gray-400 mb-4 truncate">
              <span class="font-medium">Supplier:</span> {{ product.supplier?.name }}
            </p>

            <div class="flex gap-2">
              <Link :href="route('products.show', product.id)"
                    class="btn-ghost text-xs flex-1 text-center">View</Link>
              <Link :href="route('products.edit', product.id)"
                    class="btn-secondary text-xs flex-1 text-center">Edit</Link>
              <button @click="destroy(product.id, product.name)"
                      class="btn-danger text-xs px-3">Delete</button>
            </div>
          </div>
        </div>
      </div>

      <div v-else class="text-center py-20 text-gray-400">
        <p class="text-4xl mb-3">📦</p>
        <p class="text-lg font-medium">No products found.</p>
        <Link :href="route('products.create')" class="btn-primary mt-4 inline-block">Add First Product</Link>
      </div>

      <!-- Pagination -->
      <div v-if="products.last_page > 1" class="flex justify-center gap-1 flex-wrap">
        <Link v-for="link in products.links" :key="link.label"
              :href="link.url || '#'"
              :class="['pagination-btn', link.active ? 'active' : '', !link.url ? 'disabled' : '']">
          <span v-html="link.label"></span>
        </Link>
      </div>

    </div>
  </AuthenticatedLayout>
</template>

<script>
// helper outside setup – inline in SFC script tag
function categoryColor(cat) {
  const map = {
    'Peripherals':      '#6366f1',
    'Accessories':      '#f59e0b',
    'Displays':         '#10b981',
    'Storage':          '#3b82f6',
    'Memory':           '#8b5cf6',
    'Graphics':         '#ef4444',
    'Furniture':        '#84cc16',
    'Office Supplies':  '#06b6d4',
    'Office Equipment': '#f97316',
  }
  return map[cat] ?? '#94a3b8'
}
</script>

<style scoped>
.btn-primary   { @apply inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors; }
.btn-secondary { @apply inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors; }
.btn-ghost     { @apply inline-flex items-center px-3 py-2 text-gray-600 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors; }
.btn-danger    { @apply inline-flex items-center px-3 py-2 text-red-600 text-sm font-medium rounded-lg hover:bg-red-50 transition-colors; }
.input-field   { @apply w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500; }
.badge         { @apply inline-block px-2 py-0.5 rounded-full text-xs font-semibold; }
.badge-success { @apply bg-emerald-100 text-emerald-800; }
.badge-warning { @apply bg-amber-100 text-amber-800; }
.badge-error   { @apply bg-red-100 text-red-800; }
.badge-ghost   { @apply bg-gray-100 text-gray-500; }
.pagination-btn { @apply px-3 py-1.5 text-sm rounded-lg border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 transition-colors; }
.pagination-btn.active { @apply bg-indigo-600 text-white border-indigo-600; }
.pagination-btn.disabled { @apply opacity-40 pointer-events-none; }
</style>
