import { createRouter, createWebHistory } from 'vue-router'

import RootLayout from '@/layouts/RootLayout.vue'
import AuthLayout from '@/layouts/AuthLayout.vue'

const router = createRouter({
	history: createWebHistory(),
	routes: [
		{
			path: '/',
			component: RootLayout,
			children: [
				{
					path: 'auth',
					component: AuthLayout,
					children: [
						{
							path: 'register',
							name: 'register',
							component: () => import('@/pages/Register.vue')
						},
					]
				},
			]
		}
	]
})

export default router
