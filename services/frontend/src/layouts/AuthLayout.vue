<script setup lang="ts">
import { RouterView } from 'vue-router'
</script>

<template>
  <div class="bg-background h-screen flex flex-col justify-between">
    <header class="border-b border-border">
      <div class="container mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
          <router-link
            to="/"
            class="text-xl font-bold text-primary hover:text-primary/80 transition-colors"
          >
            FinTech App
          </router-link>

          <nav class="flex items-center gap-6">
            <router-link
              to="/register"
              class="text-sm text-muted-foreground hover:text-foreground transition-colors"
              active-class="text-foreground font-medium"
            >
              Регистрация
            </router-link>
          </nav>
        </div>
      </div>
    </header>

    <main class="container mx-auto px-4 py-8">
      <RouterView />
    </main>

    <footer class="border-t border-border mt-8">
      <div class="container mx-auto px-4 py-6">
        <p class="text-center text-sm text-muted-foreground">
          © 2026 FinTech App. Все права защищены.
        </p>
      </div>
    </footer>
  </div>
</template>
