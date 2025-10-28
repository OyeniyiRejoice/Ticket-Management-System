<template>
  <div>
    <NavBar />
    
    <div class="auth-container">
      <div class="auth-box">
      <h2>Welcome Back 👋</h2>
      <p>Sign in to manage your tickets</p>

      <form @submit.prevent="handleSubmit">
        <div class="input-group">
          <label>Email</label>
          <input type="email" v-model="email" placeholder="Enter your email" />
        </div>

        <div class="input-group">
          <label>Password</label>
          <input type="password" v-model="password" placeholder="Enter your password" />
        </div>

        <p v-if="error" class="error">{{ error }}</p>

        <button type="submit" class="btn-primary">Login</button>
      </form>

      <p class="signup-link">
        Don’t have an account? <span class="auth-link" @click="goSignup">Sign Up</span>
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
  name: 'LoginPage',
  components: { NavBar },
  setup() {
    const email = ref('')
    const password = ref('')
    const error = ref('')
    const router = useRouter()

    const handleSubmit = async () => {
      error.value = ''
      if (!email.value || !password.value) {
        error.value = 'Please fill in all fields'
        return
      }

      const session = { email: email.value }
      localStorage.setItem('ticketapp_session', JSON.stringify(session))
  // use composable toast
  try { useToast().add('Login successful', 'success') } catch(e){}
      router.push('/dashboard')
    }

  const goSignup = () => router.push('/auth/signup')

    return { email, password, error, handleSubmit, goSignup }
  }
}
</script>

<style scoped>
@import './auth.css';
</style>
