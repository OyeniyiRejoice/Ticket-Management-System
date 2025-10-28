<template>
  <div>
    <NavBar />
    <main class="dashboard">
      <header class="dashboard-header">
        <h1>🎟️ Ticket Dashboard</h1>
        <div class="user-section">
          <div class="user-info">
            <span class="user-greeting">Welcome,</span>
            <span class="user-email">{{ user?.email }}</span>
          </div>
          <button @click="logout" class="btn-logout">Logout</button>
        </div>
      </header>

      <section class="stats-section">
        <div class="stat-card open">
          <h3>Open Tickets</h3>
          <p>{{ openCount }}</p>
        </div>
        <div class="stat-card in_progress">
          <h3>In Progress Tickets</h3>
          <p>{{ inProgressCount }}</p>
        </div>
        <div class="stat-card closed">
          <h3>Closed Tickets</h3>
          <p>{{ closedCount }}</p>
        </div>
      </section>

      <section class="ticket-list">
        <h2>My Tickets</h2>
        <p>View or manage your tickets in the Ticket Manager page.</p>
      </section>
    </main>
  </div>
</template>

<script>
import { computed, onMounted, ref } from 'vue'
import NavBar from '../components/NavBar.vue'
import { useTicketStore } from "../store/ticketStore";

export default {
  name: 'Dashboard',
  components: { NavBar },
  setup() {
    const store = useTicketStore();
    const user = ref(null)

    onMounted(() => {
      try {
        user.value = JSON.parse(localStorage.getItem('ticketapp_session')) || null
      } catch (err) {
        user.value = null
      }
    })

    const userTickets = computed(() => store.tickets || [])

    const openCount = computed(() => userTickets.value.filter(t => t.status === 'open').length)
    const inProgressCount = computed(() => userTickets.value.filter(t => t.status === 'in_progress').length)
    const closedCount = computed(() => userTickets.value.filter(t => t.status === 'closed').length)

    const logout = () => {
      localStorage.removeItem('ticketapp_session')
      window.location.href = '/auth/login'
    }

    return { user, openCount, inProgressCount, closedCount, logout }
  }
}
</script>

<style scoped>
@import "./dashboard.css";
</style>
