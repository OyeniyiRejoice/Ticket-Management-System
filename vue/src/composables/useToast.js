import { reactive } from 'vue'

const toasts = reactive([])

function add(message, type = 'info', timeout = 3500) {
  const id = Date.now() + Math.floor(Math.random() * 1000)
  const t = { id, message, type }
  toasts.push(t)
  if (timeout > 0) {
    setTimeout(() => remove(id), timeout)
  }
  return id
}

function remove(id) {
  const idx = toasts.findIndex(t => t.id === id)
  if (idx !== -1) toasts.splice(idx, 1)
}

export function useToast() {
  return { toasts, add, remove }
}

// also expose a global helper for legacy code if needed
if (typeof window !== 'undefined') {
  window.__toast__ = {
    add: (msg, type) => add(msg, type)
  }
}
