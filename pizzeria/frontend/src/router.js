import { createRouter, createWebHistory } from 'vue-router'
import { sesion, cargarSesion, inicioPorRol } from './auth'

const routes = [
  { path: '/', redirect: '/login' },
  { path: '/login', component: () => import('./views/Login.vue') },
  {
    path: '/admin',
    component: () => import('./views/admin/AdminLayout.vue'),
    meta: { rol: 'admin' },
    children: [
      { path: '', component: () => import('./views/admin/Resumen.vue') },
      { path: 'productos', component: () => import('./views/admin/Productos.vue') },
    ],
  },
  {
    path: '/caja',
    component: () => import('./views/caja/CajaLayout.vue'),
    meta: { rol: 'usuario' },
    children: [{ path: '', component: () => import('./views/caja/Inicio.vue') }],
  },
]

const router = createRouter({ history: createWebHistory(), routes })

// Guardia: protege las rutas según sesión y rol
router.beforeEach(async (to) => {
  await cargarSesion()
  const u = sesion.usuario
  const rolRequerido = to.matched.find((r) => r.meta.rol)?.meta.rol

  if (rolRequerido && !u) return '/login'
  if (rolRequerido && u.rol !== rolRequerido) return inicioPorRol(u.rol)
  if (to.path === '/login' && u) return inicioPorRol(u.rol)
})

export default router
