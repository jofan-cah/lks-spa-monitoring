import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    // Auth
    {
      path: '/login',
      name: 'Login',
      component: () => import('@/views/auth/Login.vue'),
      meta: { guest: true },
    },
    {
      path: '/register',
      name: 'Register',
      component: () => import('@/views/auth/Register.vue'),
      meta: { guest: true },
    },

    // Admin
    {
      path: '/admin',
      component: () => import('@/layouts/AdminLayout.vue'),
      meta: { auth: true, role: 'admin' },
      children: [
        { path: '', redirect: '/admin/dashboard' },
        { path: 'dashboard', name: 'AdminDashboard', component: () => import('@/views/admin/Dashboard.vue') },
        { path: 'bantuan', name: 'AdminBantuan', component: () => import('@/views/admin/Bantuan.vue') },
        { path: 'users', name: 'AdminUsers', component: () => import('@/views/admin/Users.vue') },
        { path: 'customers', name: 'AdminCustomers', component: () => import('@/views/admin/Customers.vue') },
        { path: 'ticketings', name: 'AdminTicketings', component: () => import('@/views/admin/Ticketings.vue') },
      ],
    },

    // Survey
    {
      path: '/survey',
      component: () => import('@/layouts/SurveyLayout.vue'),
      meta: { auth: true, role: 'survey' },
      children: [
        { path: '', redirect: '/survey/ticketings' },
        { path: 'ticketings', name: 'SurveyTicketings', component: () => import('@/views/survey/Ticketings.vue') },
      ],
    },

    // Customer
    {
      path: '/customer',
      component: () => import('@/layouts/CustomerLayout.vue'),
      meta: { auth: true, role: 'customer' },
      children: [
        { path: '', redirect: '/customer/dashboard' },
        { path: 'dashboard', name: 'CustomerDashboard', component: () => import('@/views/customer/Dashboard.vue') },
        { path: 'profile', name: 'CustomerProfile', component: () => import('@/views/customer/Profile.vue') },
        { path: 'umkm', name: 'CustomerUmkm', component: () => import('@/views/customer/Umkm.vue') },
        { path: 'ticketings', name: 'CustomerTicketings', component: () => import('@/views/customer/Ticketings.vue') },
      ],
    },

    // Root + fallback
    { path: '/', redirect: '/login' },
    { path: '/:pathMatch(.*)*', redirect: '/login' },
  ],
})

router.beforeEach((to, from, next) => {
  const auth = useAuthStore()

  if (to.meta.guest && auth.isLoggedIn) {
    const redirects = { admin: '/admin/dashboard', survey: '/survey/ticketings', customer: '/customer/dashboard' }
    return next(redirects[auth.role] || '/login')
  }

  if (to.meta.auth && !auth.isLoggedIn) {
    return next('/login')
  }

  if (to.meta.role && auth.role !== to.meta.role) {
    const redirects = { admin: '/admin/dashboard', survey: '/survey/ticketings', customer: '/customer/dashboard' }
    return next(redirects[auth.role] || '/login')
  }

  next()
})

export default router
