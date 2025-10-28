<template>
  <nav class="navbar">
    <div class="nav-inner max-w-[1440px] mx-auto p-4">
      <div class="left">
        <div class="logo"><router-link to="/">🎟️ TicketApp</router-link></div>
      </div>

      <button class="burger" @click="open = !open" aria-label="Toggle menu">
        <span :class="{ 'open': open }">☰</span>
      </button>

      <div class="links" :class="{ 'show': open }">
        <router-link to="/dashboard">Dashboard</router-link>
        <router-link to="/tickets">Tickets</router-link>
      
        <template v-if="session">
          <!--<span class="nav-email">{{ session.email }}</span> -->
          <!--<button class="btn-logout" @click="logout">Logout</button>-->
        </template>
        <template v-else>
          <router-link to="/auth/login">Login</router-link>
          <router-link to="/auth/signup">Signup</router-link>
        </template>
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
.nav-inner { display: flex; align-items: center; justify-content: space-between;  margin: 0 auto; padding: 1rem 2rem;  position: relative; }
.logo a { color: #fff; font-weight: 700; text-decoration: none }
.links { display: flex; gap: 1rem; align-items: center }
.links a { color: #cbd5e1; text-decoration: none; padding: 0.35rem 0.5rem; border-radius:6px }
.links a.router-link-active { background: rgba(255,255,255,0.04); color: #fff }
.burger { display: none; background: transparent; border: none; color: #cbd5e1; font-size: 1.25rem }

@media (max-width: 768px) {
  .burger { display: block }
  .links { position: absolute; top: 64px; right: 12px; background: rgba(13,27,42,0.98); padding: 0.75rem; border-radius: 8px; flex-direction: column; display: none }
  .links.show { display: flex }
  .nav-inner { position: relative }
}

@media (max-width: 420px) {
  .links { right: 8px; top: 56px; }
}
</style>
