<script setup lang="ts">
import {toTypedSchema} from '@vee-validate/zod'
import {useForm, Field as VeeField} from 'vee-validate'
import {z} from 'zod'
import {auth} from '@/api/auth'
import type { SignUpPayload } from '@/api/auth'
import {Button} from '@/components/ui/button'
import {
  Card,
  CardContent,
  CardDescription,
  CardFooter,
  CardHeader,
  CardTitle,
} from '@/components/ui/card'
import {
  Field,
  FieldDescription,
  FieldError,
  FieldLabel,
} from '@/components/ui/field'
import {Input} from '@/components/ui/input'
import {ref} from 'vue'
import {useRouter} from 'vue-router'
import Cookies from "js-cookie";

const formSchema = toTypedSchema(
  z.object({
    email: z.string().email('Введите корректный email'),
    lastName: z.string().min(2, 'Фамилия должна быть минимум 2 символа'),
    firstName: z.string().min(2, 'Имя должно быть минимум 2 символа'),
    middleName: z.string().min(2, 'Отчество должно быть минимум 2 символа'),
    password: z
      .string()
      .min(6, 'Пароль должен быть минимум 6 символов')
      .regex(/[A-Z]/, 'Пароль должен содержать заглавную букву')
      .regex(/[0-9]/, 'Пароль должен содержать цифру'),
  })
)

const router = useRouter()
const formError = ref<string | null>(null)

const {handleSubmit, isSubmitting} = useForm({
  validationSchema: formSchema,
  initialValues: {
    email: '',
    lastName: '',
    firstName: '',
    middleName: '',
    password: '',
  },
})

const onSubmit = handleSubmit(async (values) => {
  formError.value = null

  const payload: SignUpPayload = {
    email: values.email,
    password: values.password,
    firstName: values.firstName,
    lastName: values.lastName,
    middleName: values.middleName,
  }

  try {
    const {token} = await auth.signUp(payload)

    Cookies.set('token', token)

    alert('Регистрация успешна!')
  } catch (error: any) {
    console.error('Ошибка регистрации:', error)
    formError.value =
      error.response?.data?.message || 'Произошла ошибка при регистрации'
  }
})
</script>
<template>
  <div class="max-w-3xl mx-auto">
    <Card>
      <CardHeader>
        <CardTitle class="text-2xl text-center">
          Регистрация
        </CardTitle>
        <CardDescription class="text-center">
          Создайте аккаунт для доступа к системе
        </CardDescription>
      </CardHeader>

      <CardContent>
        <form id="form-register" @submit="onSubmit" class="space-y-6">
          <!-- Email -->
          <VeeField name="email" v-slot="{ field, errors }">
            <Field :data-invalid="!!errors.length">
              <FieldLabel>Email</FieldLabel>
              <Input
                v-bind="field"
                type="email"
                placeholder="your@email.com"
                :aria-invalid="!!errors.length"
              />
              <FieldError v-if="errors.length" :errors="errors"/>
            </Field>
          </VeeField>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <VeeField name="lastName" v-slot="{ field, errors }">
              <Field :data-invalid="!!errors.length">
                <FieldLabel>Фамилия</FieldLabel>
                <Input
                  v-bind="field"
                  placeholder="Иванов"
                  :aria-invalid="!!errors.length"
                />
                <FieldError v-if="errors.length" :errors="errors"/>
              </Field>
            </VeeField>

            <VeeField name="firstName" v-slot="{ field, errors }">
              <Field :data-invalid="!!errors.length">
                <FieldLabel>Имя</FieldLabel>
                <Input
                  v-bind="field"
                  placeholder="Иван"
                  :aria-invalid="!!errors.length"
                />
                <FieldError v-if="errors.length" :errors="errors"/>
              </Field>
            </VeeField>

            <VeeField name="middleName" v-slot="{ field, errors }">
              <Field :data-invalid="!!errors.length">
                <FieldLabel>
                  Отчество
                </FieldLabel>
                <Input
                  v-bind="field"
                  placeholder="Иванович"
                  :aria-invalid="!!errors.length"
                />
                <FieldError v-if="errors.length" :errors="errors"/>
              </Field>
            </VeeField>
          </div>

          <!-- Пароль -->
          <VeeField name="password" v-slot="{ field, errors }">
            <Field :data-invalid="!!errors.length">
              <FieldLabel>Пароль</FieldLabel>
              <Input
                v-bind="field"
                type="password"
                placeholder="Минимум 6 символов"
                :aria-invalid="!!errors.length"
              />
              <FieldDescription class="text-xs">
                Минимум 6 символов, заглавная буква и цифра
              </FieldDescription>
              <FieldError v-if="errors.length" :errors="errors"/>
            </Field>
          </VeeField>
        </form>
      </CardContent>

      <CardFooter class="flex justify-end border-t pt-6">
        <Button
          type="submit"
          form="form-register"
          :disabled="isSubmitting"
        >
          {{ isSubmitting ? 'Регистрация...' : 'Зарегистрироваться' }}
        </Button>
      </CardFooter>
    </Card>
  </div>
</template>
