import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
	history: createWebHistory(),
	routes: [
		{
			path: '/',
			redirect: '/register'
		},
		{
			path: '/register',
			name: 'register',
			component: () => import('@/pages/Register.vue'),
			meta: {
				layout: 'auth'
			}
		},
	]
})

export default router
