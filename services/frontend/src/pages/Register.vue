<script setup lang="ts">
import { toTypedSchema } from '@vee-validate/zod'
import { useForm, Field as VeeField } from 'vee-validate'
import { z } from 'zod'

import { Button } from '@/components/ui/button'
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
import { Input } from '@/components/ui/input'

// Zod schema
const formSchema = toTypedSchema(
  z.object({
    email: z
      .string()
      .email('Введите корректный email'),

    lastName: z
      .string()
      .min(2, 'Фамилия должна быть минимум 2 символа'),

    firstName: z
      .string()
      .min(2, 'Имя должно быть минимум 2 символа'),

    middleName: z
      .string()
      .optional(),

    phoneNumber: z
      .string()
      .regex(
        /^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/,
        'Введите корректный номер телефона'
      ),

    password: z
      .string()
      .min(6, 'Пароль должен быть минимум 6 символов')
      .regex(/[A-Z]/, 'Пароль должен содержать заглавную букву')
      .regex(/[0-9]/, 'Пароль должен содержать цифру'),
  })
)

const { handleSubmit, isSubmitting } = useForm({
  validationSchema: formSchema,
  initialValues: {
    email: '',
    lastName: '',
    firstName: '',
    middleName: '',
    phoneNumber: '',
    password: '',
  },
})

const onSubmit = handleSubmit((values) => {
  const fullName = `${values.lastName} ${values.firstName}${
    values.middleName ? ' ' + values.middleName : ''
  }`

  console.log('Форма отправлена:', values)
  console.log('ФИО:', fullName)

  alert('Регистрация успешна!')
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
              <FieldError v-if="errors.length" :errors="errors" />
            </Field>
          </VeeField>

          <!-- ФИО -->
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <VeeField name="lastName" v-slot="{ field, errors }">
              <Field :data-invalid="!!errors.length">
                <FieldLabel>Фамилия</FieldLabel>
                <Input
                  v-bind="field"
                  placeholder="Иванов"
                  :aria-invalid="!!errors.length"
                />
                <FieldError v-if="errors.length" :errors="errors" />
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
                <FieldError v-if="errors.length" :errors="errors" />
              </Field>
            </VeeField>

            <VeeField name="middleName" v-slot="{ field, errors }">
              <Field :data-invalid="!!errors.length">
                <FieldLabel>
                  Отчество
                  <span class="text-xs text-muted-foreground ml-1">
                    (необязательно)
                  </span>
                </FieldLabel>
                <Input
                  v-bind="field"
                  placeholder="Иванович"
                  :aria-invalid="!!errors.length"
                />
                <FieldError v-if="errors.length" :errors="errors" />
              </Field>
            </VeeField>
          </div>

          <!-- Телефон -->
          <VeeField name="phoneNumber" v-slot="{ field, errors }">
            <Field :data-invalid="!!errors.length">
              <FieldLabel>Номер телефона</FieldLabel>
              <Input
                v-bind="field"
                placeholder="+7 (999) 999-99-99"
                :aria-invalid="!!errors.length"
              />
              <FieldDescription>
                Используется для входа и восстановления доступа
              </FieldDescription>
              <FieldError v-if="errors.length" :errors="errors" />
            </Field>
          </VeeField>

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
              <FieldError v-if="errors.length" :errors="errors" />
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
