<script setup>
import Create from './Create.vue';
defineProps({ supplier: Object })
</script>
<template>
  <Create v-bind="$props" />
</template>
