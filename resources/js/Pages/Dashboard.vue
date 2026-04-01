<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'
import { onMounted, ref } from 'vue'

// Fetch stats from public API
const stats    = ref(null)
const loading  = ref(true)
const lowStock = ref([])

onMounted(async () => {
  try {
    const [statsRes, lowRes] = await Promise.all([
      fetch('/api/v1/products/stats'),
      fetch('/api/v1/products/low-stock?per_page=5'),
    ])
    const statsJson = await statsRes.json()
    const lowJson   = await lowRes.json()
    stats.value    = statsJson.data
    lowStock.value = lowJson.data ?? []
  } catch (e) {
    console.error(e)
  } finally {
    loading.value = false
  }
})

const fmt = (n) => Number(n ?? 0).toLocaleString('en-PH', { minimumFractionDigits: 2 })
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-bold text-gray-800 dark:text-black-200">Dashboard</h2>
    </template>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

      <!-- KPI cards -->
      <div v-if="!loading && stats" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="kpi-card">
          <p class="kpi-label">Total Products</p>
          <p class="kpi-value text-indigo-600">{{ stats.total_products }}</p>
        </div>
        <div class="kpi-card">
          <p class="kpi-label">Categories</p>
          <p class="kpi-value text-purple-600">{{ stats.total_categories }}</p>
        </div>
        <div class="kpi-card">
          <p class="kpi-label">Suppliers</p>
          <p class="kpi-value text-sky-600">{{ stats.total_suppliers }}</p>
        </div>
        <div class="kpi-card">
          <p class="kpi-label">Inventory Value</p>
          <p class="kpi-value text-emerald-600 text-xl">₱{{ fmt(stats.total_inventory_value) }}</p>
        </div>
        <div class="kpi-card border-l-4 border-amber-400">
          <p class="kpi-label">Low Stock</p>
          <p class="kpi-value text-amber-500">{{ stats.low_stock }}</p>
        </div>
        <div class="kpi-card border-l-4 border-red-400">
          <p class="kpi-label">Out of Stock</p>
          <p class="kpi-value text-red-500">{{ stats.out_of_stock }}</p>
        </div>
        <div class="kpi-card">
          <p class="kpi-label">Avg. Product Price</p>
          <p class="kpi-value text-gray-700 dark:text-gray-200 text-xl">₱{{ fmt(stats.average_price) }}</p>
        </div>
      </div>

      <div v-else-if="loading" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div v-for="n in 7" :key="n" class="kpi-card animate-pulse">
          <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded w-2/3 mb-3"></div>
          <div class="h-7 bg-gray-100 dark:bg-gray-600 rounded w-1/2"></div>
        </div>
      </div>

      <!-- Quick nav -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <Link :href="route('products.index')"
              class="nav-card group">
          <div class="text-3xl mb-3"></div>
          <p class="font-bold text-gray-800 dark:text-gray-100 group-hover:text-indigo-600 transition-colors">Products</p>
          <p class="text-xs text-gray-400 mt-1">Manage product catalog</p>
        </Link>
        <Link :href="route('suppliers.index')"
              class="nav-card group">
          <div class="text-3xl mb-3"></div>
          <p class="font-bold text-gray-800 dark:text-gray-100 group-hover:text-indigo-600 transition-colors">Suppliers</p>
          <p class="text-xs text-gray-400 mt-1">Manage your suppliers</p>
        </Link>
        <Link :href="route('inventory.index')"
              class="nav-card group">
          <div class="text-3xl mb-3"></div>
          <p class="font-bold text-gray-800 dark:text-gray-100 group-hover:text-indigo-600 transition-colors">Inventory</p>
          <p class="text-xs text-gray-400 mt-1">Track stock levels</p>
        </Link>
      </div>

      <!-- Low stock alert -->
      <div v-if="lowStock.length > 0"
           class="bg-white dark:bg-gray-800 rounded-2xl shadow overflow-hidden">
        <div class="px-6 py-4 border-b dark:border-gray-700 flex items-center gap-2">
          <span class="text-amber-500 text-lg">⚠️</span>
          <h3 class="font-bold text-gray-700 dark:text-gray-200">Low / Out-of-Stock Alert</h3>
        </div>
        <table class="w-full text-sm">
          <thead class="bg-gray-50 dark:bg-gray-700 text-xs text-gray-500 uppercase tracking-wider">
            <tr>
              <th class="px-5 py-3 text-left">Product</th>
              <th class="px-5 py-3 text-left">Supplier</th>
              <th class="px-5 py-3 text-center">Available</th>
              <th class="px-5 py-3 text-center">Reorder At</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            <tr v-for="p in lowStock" :key="p.id">
              <td class="px-5 py-3 font-medium text-gray-800 dark:text-gray-100">{{ p.name }}</td>
              <td class="px-5 py-3 text-gray-500 text-xs">{{ p.supplier?.name }}</td>
              <td class="px-5 py-3 text-center font-extrabold"
                  :class="p.inventory?.quantity_available <= 0 ? 'text-red-500' : 'text-amber-500'">
                {{ p.inventory?.quantity_available ?? 0 }}
              </td>
              <td class="px-5 py-3 text-center text-gray-500">{{ p.inventory?.reorder_level }}</td>
            </tr>
          </tbody>
        </table>
        <div class="px-6 py-3 border-t dark:border-gray-700">
          <Link :href="route('inventory.index', { stock: 'low' })"
                class="text-sm text-indigo-500 hover:underline">View all low stock →</Link>
        </div>
      </div>

    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
.kpi-card  { @apply bg-white dark:bg-gray-800 rounded-2xl shadow p-5; }
.kpi-label { @apply text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1; }
.kpi-value { @apply text-3xl font-extrabold; }
.nav-card  { @apply bg-white dark:bg-gray-800 rounded-2xl shadow p-6 hover:shadow-lg transition-shadow text-center cursor-pointer; }
</style>
