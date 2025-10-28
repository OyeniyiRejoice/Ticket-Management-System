<template>
  <form @submit.prevent="handleSubmit" class="ticket-form">
    <input
      type="text"
      placeholder="Enter ticket title"
      v-model="title"
    />

    <textarea
      placeholder="Describe the issue"
      v-model="description"
    />

    <button type="submit" class="btn-login">Add Ticket</button>
  </form>
</template>

<script>
import { ref } from 'vue'

export default {
  name: 'TicketForm',
  emits: ['submitTicket'],
  setup(_, { emit }) {
    const title = ref('')
    const description = ref('')

    const handleSubmit = () => {
      if (!title.value || !description.value) return
      emit('submitTicket', { title: title.value, description: description.value })
      title.value = ''
      description.value = ''
    }

    return { title, description, handleSubmit }
  }
}
</script>

<style scoped>
.ticket-form {
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin: 1rem 0;
}
.ticket-form input,
.ticket-form textarea {
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
}
.btn-login {
  background: #00b4d8;
  color: #052028;
  border: none;
  padding: 0.6rem 0.8rem;
  border-radius: 6px;
  cursor: pointer;
}
</style>
