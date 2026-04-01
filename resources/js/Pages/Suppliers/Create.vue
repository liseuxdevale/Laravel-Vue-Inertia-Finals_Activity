<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  supplier: { type: Object, default: null },
})

const isEdit = !!props.supplier

const form = useForm({
  name:           props.supplier?.name           ?? '',
  email:          props.supplier?.email          ?? '',
  phone:          props.supplier?.phone          ?? '',
  address:        props.supplier?.address        ?? '',
  city:           props.supplier?.city           ?? '',
  country:        props.supplier?.country        ?? 'Philippines',
  contact_person: props.supplier?.contact_person ?? '',
  status:         props.supplier?.status         ?? 'active',
  notes:          props.supplier?.notes          ?? '',
})

function submit() {
  if (isEdit) {
    form.put(route('suppliers.update', props.supplier.id))
  } else {
    form.post(route('suppliers.store'))
  }
}
</script>

<template>
  <Head :title="isEdit ? 'Edit Supplier' : 'New Supplier'" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center gap-3 text-sm">
        <Link :href="route('suppliers.index')" class="text-gray-400 hover:text-gray-600">← Suppliers</Link>
        <span class="text-gray-300">/</span>
        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">
          {{ isEdit ? 'Edit Supplier' : 'New Supplier' }}
        </h2>
      </div>
    </template>

    <div class="py-8 max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
      <form @submit.prevent="submit"
            class="bg-white dark:bg-gray-800 rounded-2xl shadow p-6 space-y-5">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

          <div class="sm:col-span-2">
            <label class="form-label">Supplier Name *</label>
            <input v-model="form.name" type="text" class="input-field"
                   :class="{ 'border-red-400': form.errors.name }" />
            <p v-if="form.errors.name" class="form-error">{{ form.errors.name }}</p>
          </div>

          <div>
            <label class="form-label">Email *</label>
            <input v-model="form.email" type="email" class="input-field"
                   :class="{ 'border-red-400': form.errors.email }" />
            <p v-if="form.errors.email" class="form-error">{{ form.errors.email }}</p>
          </div>

          <div>
            <label class="form-label">Phone</label>
            <input v-model="form.phone" type="text" class="input-field" placeholder="+63 ..." />
          </div>

          <div class="sm:col-span-2">
            <label class="form-label">Address</label>
            <input v-model="form.address" type="text" class="input-field" />
          </div>

          <div>
            <label class="form-label">City</label>
            <input v-model="form.city" type="text" class="input-field" />
          </div>

          <div>
            <label class="form-label">Country</label>
            <input v-model="form.country" type="text" class="input-field" />
          </div>

          <div>
            <label class="form-label">Contact Person</label>
            <input v-model="form.contact_person" type="text" class="input-field" />
          </div>

          <div>
            <label class="form-label">Status *</label>
            <select v-model="form.status" class="input-field">
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>

          <div class="sm:col-span-2">
            <label class="form-label">Notes</label>
            <textarea v-model="form.notes" rows="3" class="input-field"
                      placeholder="Optional notes…"></textarea>
          </div>

        </div>

        <div class="flex justify-end gap-3 pt-2">
          <Link :href="route('suppliers.index')" class="btn-ghost">Cancel</Link>
          <button type="submit" :disabled="form.processing" class="btn-primary">
            {{ form.processing ? 'Saving…' : (isEdit ? 'Update Supplier' : 'Create Supplier') }}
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
.input-field { @apply w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500; }
</style>
