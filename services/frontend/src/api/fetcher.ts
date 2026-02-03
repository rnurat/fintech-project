import axios from 'axios'
import Cookies from 'js-cookie'

const baseURL = import.meta.env.VITE_API_URL

export const fetcher = axios.create({
	baseURL,
	headers: {
		'Content-Type': 'application/json',
	},
	withCredentials: true
})

// Request interceptor: добавляем токен, если есть
fetcher.interceptors.request.use((config) => {
	const token = Cookies.get('token')
	if (token && config.headers) {
		config.headers['Authorization'] = `Bearer ${token}`
	}
	return config
}, (error) => {
	return Promise.reject(error)
})

fetcher.interceptors.response.use(
	(response) => response,
	(error) => {
		if (error.response?.status === 401) {
			console.warn('Неавторизован', error.response)
		}
		return Promise.reject(error)
	}
)
