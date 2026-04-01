<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const props = defineProps({
  suppliers: Object,
  filters:   Object,
})

const search = ref(props.filters?.search ?? '')
const status = ref(props.filters?.status ?? '')

function applyFilters() {
  router.get(route('suppliers.index'), {
    search: search.value || undefined,
    status: status.value || undefined,
  }, { preserveState: true, replace: true })
}

function destroy(id, name) {
  if (!confirm(`Delete supplier "${name}"? All associated products will be removed.`)) return
  router.delete(route('suppliers.destroy', id))
}

const flash = computed(() => usePage().props.flash)
</script>

<template>
  <Head title="Suppliers" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-800 dark:text-black-200">Suppliers</h2>
        <Link :href="route('suppliers.create')" class="btn-primary">+ New Supplier</Link>
      </div>
    </template>

    <div class="py-8 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

      <div v-if="flash?.success"
           class="p-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
        {{ flash.success }}
      </div>

      <!-- Filters -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow p-5 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[200px]">
          <label class="text-xs text-gray-500 mb-1 block">Search</label>
          <input v-model="search" @keyup.enter="applyFilters" type="text"
                 placeholder="Name, email, city…" class="input-field" />
        </div>
        <div class="w-40">
          <label class="text-xs text-gray-500 mb-1 block">Status</label>
          <select v-model="status" class="input-field">
            <option value="">All</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        <button @click="applyFilters" class="btn-primary text-sm">Filter</button>
        <button @click="search=''; status=''; router.get(route('suppliers.index'))"
                class="btn-ghost text-sm">Reset</button>
      </div>

      <!-- Table -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow overflow-hidden">
        <table class="w-full text-sm">
          <thead class="bg-gray-50 dark:bg-gray-700 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">
            <tr>
              <th class="px-5 py-3 text-left">Supplier</th>
              <th class="px-5 py-3 text-left">Contact</th>
              <th class="px-5 py-3 text-left">Location</th>
              <th class="px-5 py-3 text-center">Products</th>
              <th class="px-5 py-3 text-center">Status</th>
              <th class="px-5 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
            <tr v-for="s in suppliers.data" :key="s.id"
                class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
              <td class="px-5 py-4">
                <p class="font-semibold text-gray-800 dark:text-gray-100">{{ s.name }}</p>
                <p class="text-gray-400 text-xs">{{ s.email }}</p>
              </td>
              <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                <p>{{ s.contact_person || '—' }}</p>
                <p class="text-xs">{{ s.phone }}</p>
              </td>
              <td class="px-5 py-4 text-gray-500 dark:text-gray-400">
                {{ s.city }}, {{ s.country }}
              </td>
              <td class="px-5 py-4 text-center">
                <span class="inline-block bg-indigo-100 text-indigo-700 text-xs font-bold px-2.5 py-1 rounded-full">
                  {{ s.products_count }}
                </span>
              </td>
              <td class="px-5 py-4 text-center">
                <span :class="[
                  'text-xs font-semibold px-2 py-1 rounded-full',
                  s.status === 'active'
                    ? 'bg-emerald-100 text-emerald-700'
                    : 'bg-gray-100 text-gray-500'
                ]">{{ s.status }}</span>
              </td>
              <td class="px-5 py-4 text-right space-x-1">
                <Link :href="route('suppliers.show', s.id)"
                      class="btn-xs-ghost">View</Link>
                <Link :href="route('suppliers.edit', s.id)"
                      class="btn-xs-secondary">Edit</Link>
                <button @click="destroy(s.id, s.name)"
                        class="btn-xs-danger">Delete</button>
              </td>
            </tr>
            <tr v-if="!suppliers.data.length">
              <td colspan="6" class="px-5 py-12 text-center text-gray-400">
                No suppliers found.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div v-if="suppliers.last_page > 1" class="flex justify-center gap-1 flex-wrap">
        <Link v-for="link in suppliers.links" :key="link.label"
              :href="link.url || '#'"
              :class="['pagination-btn', link.active ? 'active' : '', !link.url ? 'disabled' : '']">
          {{ link.label }}
        </Link>
      </div>

    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
.btn-primary    { @apply inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors; }
.btn-ghost      { @apply inline-flex items-center px-4 py-2 text-gray-600 dark:text-gray-300 text-sm font-medium rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors; }
.btn-xs-ghost   { @apply text-xs px-3 py-1.5 rounded-lg text-gray-600 hover:bg-gray-100 transition-colors; }
.btn-xs-secondary { @apply text-xs px-3 py-1.5 rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 transition-colors; }
.btn-xs-danger  { @apply text-xs px-3 py-1.5 rounded-lg text-red-500 hover:bg-red-50 transition-colors; }
.input-field    { @apply w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500; }
.pagination-btn { @apply px-3 py-1.5 text-sm rounded-lg border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-50 transition-colors; }
.pagination-btn.active   { @apply bg-indigo-600 text-white border-indigo-600; }
.pagination-btn.disabled { @apply opacity-40 pointer-events-none; }
</style>
