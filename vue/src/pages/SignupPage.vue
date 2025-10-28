<template>
  <div>
    <NavBar />
    <div class="auth-container">
      <div class="auth-box">
      <h2>Sign Up</h2>

      <p v-if="error" class="error">{{ error }}</p>
      <p v-if="success" class="success">{{ success }}</p>

      <form @submit.prevent="handleSubmit">
        <div class="input-group">
          <label>Full Name</label>
          <input type="text" v-model="name" placeholder="Jane Doe" />
        </div>

        <div class="input-group">
          <label>Email</label>
          <input type="email" v-model="email" placeholder="name@example.com" />
        </div>

        <div class="input-group">
          <label>Password</label>
          <input type="password" v-model="password" placeholder="••••••••" />
        </div>

        <button type="submit" class="btn-primary">Sign Up</button>
      </form>

      <p>
        Already have an account? <span class="auth-link" @click="goLogin">Login</span>
      </p>
    </div>
    </div>
  </div>
</template>

<script>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import NavBar from '../components/NavBar.vue'
import { useToast } from '../composables/useToast'
import './auth.css'

export default {
  name: 'SignupPage',
  components: { NavBar },
  setup() {
    const name = ref('')
    const email = ref('')
    const password = ref('')
    const error = ref('')
    const success = ref('')
    const router = useRouter()

    const handleSubmit = async () => {
      error.value = ''
      success.value = ''
      if (!email.value || !password.value || !name.value) {
        error.value = 'Please fill in all fields'
        return
      }

      const users = JSON.parse(localStorage.getItem('ticketapp_users')) || []
      const exists = users.find(u => u.email === email.value)
      if (exists) {
        error.value = 'User already exists. Please log in.'
        return
      }

  users.push({ name: name.value, email: email.value, password: password.value })
  localStorage.setItem('ticketapp_users', JSON.stringify(users))
  success.value = 'Signup successful! Redirecting...'
  try { useToast().add('Signup successful', 'success') } catch(e){}
  setTimeout(() => router.push('/auth/login'), 1200)
    }

  const goLogin = () => router.push('/auth/login')

    return { name, email, password, error, success, handleSubmit, goLogin }
  }
}
</script>

<style scoped>
@import './auth.css';
</style>
