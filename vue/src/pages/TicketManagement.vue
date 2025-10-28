<template>
  <div>
    <NavBar />
    <main class="dashboard">
      <header class="dashboard-header">
        <h1>🎫 Ticket Manager</h1>
      </header>

      <section class="create-ticket">
        <h2>Create New Ticket</h2>
        <TicketForm @submitTicket="onCreate" />
      </section>

      <section class="ticket-list">
        <h2>My Tickets</h2>
        <div class="filter-section">
          <label>Filter:</label>
          <select v-model="filter">
            <option value="all">All</option>
            <option value="open">Open</option>
            <option value="in_progress">In Progress</option>
            <option value="closed">Closed</option>
          </select>
        </div>

        <div v-if="filteredTickets.length === 0">
          <p>No tickets found for your account.</p>
        </div>

        <ul class="ticket-items">
          <TicketCard
            v-for="t in filteredTickets"
            :key="t.id"
            :ticket="t"
            @deleteTicket="deleteTicket"
            @updateTicket="updateTicket"
            @editTicket="openEdit"
          />
        </ul>
      </section>

      <!-- Edit Modal -->
      <div v-if="editing" class="modal-backdrop">
        <div class="modal">
          <h3>Edit Ticket</h3>
          <form class="edit-form" @submit.prevent="saveEdit">
            <p v-if="error" class="error-text">{{ error }}</p>
            <label>Title</label>
            <input v-model="editTitle" />

            <label>Description</label>
            <textarea v-model="editDescription"></textarea>

            <label>Status</label>
            <select v-model="editStatus">
              <option value="open">Open</option>
              <option value="in_progress">In Progress</option>
              <option value="closed">Closed</option>
            </select>

            <div class="modal-actions">
              <button type="button" class="btn-outline" @click="cancelEdit">Cancel</button>
              <button type="submit" class="btn-primary">Save</button>
            </div>
          </form>
        </div>
      </div>
    </main>
  </div>
</template>

<script>
import { ref, computed, onMounted } from 'vue'
import { useTicketStore } from '../store/ticketStore'
import { useToast } from '../composables/useToast'
import NavBar from '../components/NavBar.vue'
import TicketForm from '../components/TicketForm.vue'
import TicketCard from '../components/TicketCard.vue'

export default {
  name: 'TicketManagement',
  components: { NavBar, TicketForm, TicketCard },
    setup() {
      const addToast = (msg, type) => alert(`${type.toUpperCase()}: ${msg}`)

      /*const { add: addToast } = useToast()*/
    const store = useTicketStore()
    const filter = ref('all')
    const user = ref(null)

    const editing = ref(null)
    const editTitle = ref('')
    const editDescription = ref('')
    const editStatus = ref('open')
    const error = ref('')

    onMounted(() => {
      try { user.value = JSON.parse(localStorage.getItem('ticketapp_session')) || null } catch { user.value = null }
    })

    const userTickets = computed(() => (store.tickets || []).filter(t => t.user === user.value?.email))

    const filteredTickets = computed(() => filter.value === 'all' ? userTickets.value : userTickets.value.filter(t => t.status === filter.value))

    const onCreate = (payload) => {
      const sessionEmail = (() => { try { return JSON.parse(localStorage.getItem('ticketapp_session'))?.email } catch { return null } })()
      const ticket = { id: Date.now(), title: payload.title, description: payload.description, status: 'open', user: sessionEmail }
      store.addTicket(ticket)
      addToast('Ticket created', 'success')
    }

    const deleteTicket = (id) => {
      if (!confirm('Delete this ticket?')) return
      store.deleteTicket(id)
      addToast('Ticket deleted', 'success')
    }

    const updateTicket = (id, updated) => {
      store.updateTicket(id, updated)
      addToast('Ticket updated', 'success')
    }

    const openEdit = (ticket) => {
      editing.value = ticket
      editTitle.value = ticket.title
      editDescription.value = ticket.description
      editStatus.value = ticket.status || 'open'
      error.value = ''
    }

    const cancelEdit = () => { editing.value = null }

    const saveEdit = () => {
      if (!editTitle.value || !editTitle.value.trim()) { error.value = 'Title is required'; return }
      if (!['open','in_progress','closed'].includes(editStatus.value)) { error.value = 'Invalid status'; return }
      updateTicket(editing.value.id, { title: editTitle.value.trim(), description: editDescription.value.trim(), status: editStatus.value })
      editing.value = null
    }

    return { filter, filteredTickets, onCreate, deleteTicket, updateTicket, openEdit, editing, editTitle, editDescription, editStatus, cancelEdit, saveEdit, error }
  }
}
</script>

<style>
@import "./dashboard.css";
</style>
