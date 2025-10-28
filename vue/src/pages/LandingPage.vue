
<template>
  <div>
    <NavBar />
    <main class="landing-container">
      <section class="hero">
        <div class="hero-content">
          <h1>Welcome to <span>TicketApp</span> 🎟️</h1>
          <p>
            Manage, track, and organize your tickets with ease. Our platform provides a seamless experience for handling all your ticketing needs
          </p>
          <div class="hero-buttons">
            <router-link to="/auth/login" class="btn-primary">Login</router-link>
            <router-link to="/auth/signup" class="btn-outline">Get Started</router-link>
          </div>
        </div>


        <!-- Decorative Circle -->
        <div class="circle-deco"></div>

        <!-- Wavy SVG Background -->
        <svg class="wave" viewBox="0 0 1440 320">
          <path fill="#0d1b2a" fill-opacity="1" 
            d="M0,224L40,208C80,192,160,160,240,144C320,128,400,128,480,154.7C560,181,640,235,720,240C800,245,880,203,960,170.7C1040,139,1120,117,1200,106.7C1280,96,1360,96,1400,96L1440,96L1440,320L0,320Z">
          </path>
        </svg>
      </section>
    </main>
  </div>
</template>

<script setup>
import NavBar from '../components/NavBar.vue'
</script>

<style scoped>
.landing-container {
  width: 100%;
  max-width: 1440px;
  margin: 0 auto;
  padding: 0 1rem;
  overflow: hidden;
  box-sizing: border-box;
}


.hero {
  position: relative;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  flex-direction: column;
  background: linear-gradient(135deg, #1b263b, #0d1b2a);
  color: #fff;
  padding: 2rem;
}

.hero-content {
  z-index: 2;
  max-width: 700px;
  
}

.hero h1 {
  font-size: 2.8rem;
  margin-bottom: 1rem;
}

.hero h1 span {
  color: #00b4d8;
}

.hero p {
  font-size: 1.2rem;
  line-height: 1.6;
  opacity: 0.9;
  margin-bottom: 2rem;
}

.hero-buttons {
  display: flex;
  justify-content: center;
  gap: 1rem;
}

.btn-primary {
  background: #00b4d8;
  color: #fff;
  padding: 0.8rem 1.5rem;
  border-radius: 30px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}

.btn-primary:hover { background: #0096c7; }

.btn-outline {
  border: 2px solid #00b4d8;
  color: #00b4d8;
  padding: 0.8rem 1.5rem;
  border-radius: 30px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}

.btn-outline:hover { background: #00b4d8; color: #fff; }

.circle-deco {
  position: absolute;
  top: 15%;
  right: 10%;
  width: 120px;
  height: 120px;
  background: rgba(0, 180, 216, 0.3);
  border-radius: 50%;
  filter: blur(5px);
  z-index: 1;
}

.wave {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 100%;
  z-index: 0;
}

@media (max-width: 768px) {
  .hero h1 { font-size: 2rem; }
  .hero p { font-size: 1rem; }
  .circle-deco { width: 80px; height: 80px; top: 10%; right: 5%; }
  .hero-buttons { flex-direction: column; gap: 0.8rem; }
}

</style>
