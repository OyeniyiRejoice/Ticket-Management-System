import { createRouter, createWebHistory } from 'vue-router';
import LandingPage from '../pages/LandingPage.vue';
import LoginPage from '../pages/LoginPage.vue';
import SignupPage from '../pages/SignupPage.vue';
import Dashboard from '../pages/Dashboard.vue';
import TicketManagement from '../pages/TicketManagement.vue';

const routes = [
  { path: '/', component: LandingPage },
  { path: '/auth/login', component: LoginPage },
  { path: '/auth/signup', component: SignupPage },
  { path: '/dashboard', component: Dashboard, meta: { requiresAuth: true } },
  { path: '/tickets', component: TicketManagement, meta: { requiresAuth: true } },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// Protect routes
router.beforeEach((to, from, next) => {
  const session = localStorage.getItem('ticketapp_session');
  if (to.meta.requiresAuth && !session) next('/auth/login');
  else next();
});

export default router;
