<template>
  <div class="toast-root" aria-live="polite" aria-atomic="true">
    <div class="toast" v-for="t in toasts" :key="t.id" :class="t.type">
      <div class="toast-body">{{ t.message }}</div>
      <button class="toast-close" @click="remove(t.id)">✕</button>
    </div>
  </div>
</template>

<script setup>
import { useToast } from '../composables/useToast'
const { toasts, remove } = useToast()
</script>

<style scoped>
.toast-root { position: fixed; right: 16px; bottom: 16px; display:flex; flex-direction:column; gap:8px; z-index:2000 }
.toast { background: rgba(15,23,36,0.95); color: #fff; padding: 10px 12px; border-radius:8px; display:flex; align-items:center; gap:8px; min-width:200px; box-shadow:0 6px 18px rgba(2,6,23,0.4) }
.toast.info { border-left: 6px solid #00b4d8 }
.toast.success { border-left: 6px solid #38b000 }
.toast.error { border-left: 6px solid #e63946 }
.toast-body { flex:1 }
.toast-close { background:transparent; border:none; color:#cbd5e1; cursor:pointer }
</style>
