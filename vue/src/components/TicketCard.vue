<template>
  <li :class="['ticket', ticket.status]">
    <h3>{{ ticket.title }}</h3>
    <p>{{ ticket.description }}</p>

    <div class="ticket-actions">
      <select :value="ticket.status" @change="onStatusChange($event)">
        <option value="open">Open</option>
        <option value="in_progress">In Progress</option>
        <option value="closed">Closed</option>
      </select>
      <button type="button" class="btn-primary" @click="$emit('editTicket', ticket)">Edit</button>
      <button type="button" class="btn-delete" @click="$emit('deleteTicket', ticket.id)">Delete</button>
    </div>
  </li>
</template>

<script>
export default {
  name: 'TicketCard',
  props: { ticket: Object },
  methods: {
    onStatusChange(e) {
      const newStatus = e.target.value
      this.$emit('updateTicket', this.ticket.id, { status: newStatus })
    }
  }
}
</script>

<style scoped>
.btn-delete { padding: 0.4rem 0.6rem; background: #e63946; color: white; border-radius: 6px; border: none }
.btn-primary { padding: 0.4rem 0.6rem; background: #00b4d8; color: #052028; border-radius: 6px; border: none }
.ticket-actions { display:flex; gap:0.5rem; align-items:center; margin-top:0.6rem }
.ticket h3 { margin:0 0 0.25rem 0 }
.ticket p { margin:0 }
</style>
