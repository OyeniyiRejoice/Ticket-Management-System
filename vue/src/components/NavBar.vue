<template>
  <nav class="navbar">
    <div class="nav-inner">
      <div class="nav-logo">
        <router-link to="/">🎟️ TicketApp</router-link>
      </div>

      <div class="links" :class="{ 'show': open }">
        <router-link to="/">Home</router-link>
        <router-link to="/dashboard">Dashboard</router-link>
        <router-link to="/tickets">Tickets</router-link>
        <template v-if="session">
          <a class="nav-email">{{ session.email }}</a>
          <button class="btn-logout" @click="logout">Logout</button>
        </template>
        <template v-else>
          <router-link to="/auth/login">Login</router-link>
          <router-link to="/auth/signup">Signup</router-link>
        </template>
      </div>

      <div class="menu-toggle" @click="open = !open" aria-label="Toggle menu">
        <div class="bar" :class="{ open: open }"></div>
        <div class="bar" :class="{ open: open }"></div>
        <div class="bar" :class="{ open: open }"></div>
      </div>
    </div>
  </nav>
</template>

<script>
import { ref, onMounted, onUnmounted } from 'vue'
import { useRouter } from 'vue-router'

export default {
  name: 'NavBar',
  setup() {
  const open = ref(false)
  const session = ref(null)
    const router = useRouter()

    function readSession() {
      try { session.value = JSON.parse(localStorage.getItem('ticketapp_session')) || null } catch { session.value = null }
    }

    function logout() {
      localStorage.removeItem('ticketapp_session')
      session.value = null
      router.push('/auth/login')
    }

    function onStorage(e) {
      if (e.key === 'ticketapp_session') readSession()
    }

    onMounted(() => {
      readSession()
      window.addEventListener('storage', onStorage)
    })
    onUnmounted(() => window.removeEventListener('storage', onStorage))

    return { open, session, logout }
  }
}
</script>

<style scoped>
.navbar { background: #0d1b2a; color: #fff; }
.nav-inner { display: flex; align-items: center; justify-content: space-between;  margin: 0 auto; padding: 1rem 2rem;  position: relative; max-width: 1440px; }
.nav-logo a { color: #fff; font-weight: 700; text-decoration: none }
.links { display: flex; gap: 1rem; align-items: center; margin-left: auto }
.links a, .links .nav-email { color: #cbd5e1; text-decoration: none; padding: 0.35rem 0.5rem; border-radius:6px }
.links a:hover, .links a.router-link-active { color: #00b4d8; background: transparent }

/* Menu toggle (3 bars) */
.menu-toggle { display: none; cursor: pointer; gap: 5px; flex-direction: column;  }
.bar { width: 25px; height: 3px; background: #fff;  transition: 0.3s; }
.bar.open:nth-child(1) { transform: rotate(-45deg) translate(5px, 5px); }
.bar.open:nth-child(2) { opacity: 0; }
.bar.open:nth-child(3) { transform: rotate(-45deg) translate(6px, -6px); }

@media (max-width: 768px) {
  .menu-toggle { display: flex }
  .links { position: absolute; top: 64px; right: 12px; background: rgba(13,27,42,0.98); padding: 0.75rem; border-radius: 8px; flex-direction: column; display: none; width: 70%; max-width: 300px }
  .links.show { display: flex }
  .nav-inner { position: relative }
}

@media (max-width: 420px) {
  .links { right: 8px; top: 56px; }
}
</style>
