<template>
  <div class="p-4 bg-white rounded-lg shadow">
    <h3 class="font-bold">{{ title }}</h3>
    <p class="text-2xl">{{ value }}</p>
  </div>
</template>

<script>
export default {
  name: "StatsCard",
  props: {
    title: String,
    value: [String, Number],
  },
};
</script>

<style scoped>
/* Optional styling */
</style>
