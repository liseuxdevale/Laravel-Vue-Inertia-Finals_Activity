<script setup>
// Edit page – reuses the same Create.vue form component
// Just passes the `product` prop so the form pre-fills
import Create from './Create.vue'

defineProps({
  product:   Object,
  suppliers: Array,
})
</script>

<template>
  <Create v-bind="$props" />
</template>
