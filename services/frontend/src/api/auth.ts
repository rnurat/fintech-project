import { fetcher } from './fetcher'

export interface SignUpPayload {
	email: string
	password: string
	firstName: string
	lastName: string
	middleName: string
}

export interface AuthResponse {
	token: string
}

export const auth = {
	signUp: async (payload: SignUpPayload): Promise<AuthResponse> => {
		const { data: payloadData } = await fetcher.post<{ data: AuthResponse }>('/auth/sign-up', payload)

		return payloadData.data
	},
}
