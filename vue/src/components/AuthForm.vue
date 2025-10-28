<template>
  <form @submit.prevent="handleSubmit" class="max-w-md mx-auto p-4 bg-white rounded shadow">
    <h2 class="text-2xl font-bold mb-4">{{ formType }}</h2>

    <label class="block mb-2">Email</label>
    <input type="email" v-model="email" class="input" />
    <p v-if="errors.email" class="text-red-500">{{ errors.email }}</p>

    <label class="block mb-2 mt-4">Password</label>
    <input type="password" v-model="password" class="input" />
    <p v-if="errors.password" class="text-red-500">{{ errors.password }}</p>

    <button type="submit" class="btn mt-4">{{ formType }}</button>
  </form>
</template>

<script>
export default {
  name: "AuthForm",
  props: { formType: String },
  data() {
    return {
      email: "",
      password: "",
      errors: {},
    };
  },
  methods: {
    handleSubmit() {
      this.errors = {};
      if (!this.email) this.errors.email = "Email is required";
      if (!this.password) this.errors.password = "Password is required";

      if (Object.keys(this.errors).length === 0) {
        // Simulate auth
        localStorage.setItem("ticketapp_session", this.email);
        this.$router.push("/dashboard");
        alert("Login/Signup successful!"); // Replace with toast later
      }
    },
  },
};
</script>

<style scoped>
.input {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #cbd5e1;
  border-radius: 0.375rem;
}
.btn {
  padding: 0.5rem 1rem;
  background-color: #2563eb;
  color: white;
  border-radius: 0.375rem;
}
</style>
