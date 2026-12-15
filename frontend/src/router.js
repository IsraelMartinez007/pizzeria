import { createRouter, createWebHistory } from 'vue-router'
import { sesion, cargarSesion, inicioPorRol } from './auth'

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/login', component: () => import('./views/Login.vue') },
  {
    path: '/admin',
    component: () => import('./views/admin/AdminLayout.vue'),
    meta: { rol: ['admin'] },
    children: [
      { path: '', component: () => import('./views/admin/Resumen.vue') },
      { path: 'productos', component: () => import('./views/admin/Productos.vue') },
      { path: 'reportes', component: () => import('./views/admin/Reportes.vue') },
      { path: 'corte', component: () => import('./views/CorteCaja.vue') },
    ],
  },
  {
    path: '/caja',
    component: () => import('./views/caja/CajaLayout.vue'),
    meta: { rol: ['usuario'] },
    children: [
      { path: '', component: () => import('./views/caja/Inicio.vue') },
      { path: 'venta/:id', component: () => import('./views/caja/Venta.vue') },
      { path: 'corte', component: () => import('./views/CorteCaja.vue') },
    ],
  },
  // El ticket lo pueden abrir los dos roles
  { path: '/ticket/:id', component: () => import('./views/Ticket.vue'), meta: { rol: ['admin', 'usuario'] } },
]

const router = createRouter({ history: createWebHistory(import.meta.env.BASE_URL), routes })

// Guardia: protege las rutas según sesión y rol
router.beforeEach(async (to) => {
  await cargarSesion()
  const u = sesion.usuario
  const rolesPermitidos = to.matched.find((r) => r.meta.rol)?.meta.rol

  if (rolesPermitidos && !u) return '/login'
  if (rolesPermitidos && !rolesPermitidos.includes(u.rol)) return inicioPorRol(u.rol)
  if (to.path === '/login' && u) return inicioPorRol(u.rol)
})

export default router
