<script setup>
import { Link } from '@inertiajs/vue3';
</script>

<template>
  <q-layout>
    <q-page-container>
      <q-page class="flex flex-center bg-grey-2">
        <q-card class="q-pa-md shadow-2 my-card" bordered>
          <q-card-section class="text-center">
            <Link href="/">
              <q-avatar size="72px">
                <img src="https://cdn.quasar.dev/logo-v2/svg/logo.svg">
              </q-avatar>
            </Link>
          </q-card-section>

          <q-card-section>
            <slot />
          </q-card-section>
        </q-card>
      </q-page>
    </q-page-container>
  </q-layout>
</template>

<style scoped>
.my-card {
  width: 100%;
  max-width: 400px;
  border-radius: 8px;
}
</style>
