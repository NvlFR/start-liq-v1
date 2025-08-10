<script setup>
import { Head, Link } from '@inertiajs/vue3';

// Data untuk ditampilkan di halaman
const features = [
  'Struktur LIQ (Laravel, Inertia, Quasar) yang ramping.',
  'Otentikasi siap pakai (Login & Register) dari Breeze.',
  'Komponen UI profesional dan lengkap dari Quasar.',
  'Build tool modern dan super cepat dengan Vite.'
];

const technologies = [
  'Laravel', 'Vue.js', 'Inertia.js', 'Quasar Framework', 'Vite'
];

const resources = [
  { name: 'Dokumentasi Laravel', url: 'https://laravel.com/docs' },
  { name: 'Dokumentasi Vue.js', url: 'https://vuejs.org/guide/introduction.html' },
  { name: 'Dokumentasi Inertia.js', url: 'https://inertiajs.com/' },
  { name: 'Dokumentasi Quasar', url: 'https://quasar.dev/' },
  { name: 'Dokumentasi Vite', url: 'https://vitejs.dev/guide/' }
];
</script>

<template>
  <Head title="Welcome to LIQ FTR" />

  <q-layout view="lHh lpr lFf">
    <q-header elevated class="bg-primary text-white">
      <q-toolbar>
        <q-toolbar-title>
          <q-avatar>
            <img src="https://cdn.quasar.dev/logo-v2/svg/logo-mono-white.svg">
          </q-avatar>
          LIQ FTR Starter Kit
        </q-toolbar-title>

        <div v-if="$page.props.auth.user">
           <Link :href="route('dashboard')">
              <q-btn flat label="Dashboard" />
           </Link>
        </div>
        <div v-else>
          <Link :href="route('login')">
            <q-btn flat label="Login" />
          </Link>
          <Link :href="route('register')">
            <q-btn flat label="Register" class="q-ml-sm" />
          </Link>
        </div>
      </q-toolbar>
    </q-header>

    <q-page-container>
      <q-page class="q-pa-md">
        <div class="text-center q-my-xl">
          <h2 class="text-h2 text-weight-bold">Selamat Datang di LIQ FTR</h2>
          <p class="text-subtitle1 text-grey-7">Starter Kit Lengkap untuk Proyek Laravel, Inertia, dan Quasar Anda.</p>
        </div>

        <div class="row q-col-gutter-md justify-center">

          <div class="col-12 col-md-4">
            <q-card class="full-height">
              <q-card-section>
                <div class="text-h6"><q-icon name="star" class="q-mr-sm" />Features</div>
                <div class="text-subtitle2">Fitur unggulan starter kit ini.</div>
              </q-card-section>
              <q-list bordered separator>
                <q-item v-for="feature in features" :key="feature">
                  <q-item-section avatar>
                    <q-icon color="primary" name="check_circle" />
                  </q-item-section>
                  <q-item-section>{{ feature }}</q-item-section>
                </q-item>
              </q-list>
            </q-card>
          </div>

          <div class="col-12 col-md-4">
            <q-card class="full-height">
              <q-card-section>
                <div class="text-h6"><q-icon name="memory" class="q-mr-sm" />Technologies</div>
                <div class="text-subtitle2">Dibangun dengan teknologi modern.</div>
              </q-card-section>
              <q-list bordered separator>
                <q-item v-for="tech in technologies" :key="tech">
                    <q-item-section avatar>
                      <q-icon color="secondary" name="settings_suggest" />
                    </q-item-section>
                  <q-item-section>{{ tech }}</q-item-section>
                </q-item>
              </q-list>
            </q-card>
          </div>

          <div class="col-12 col-md-4">
            <q-card class="full-height">
              <q-card-section>
                <div class="text-h6"><q-icon name="school" class="q-mr-sm" />Resources</div>
                <div class="text-subtitle2">Dokumentasi untuk dipelajari.</div>
              </q-card-section>
              <q-list bordered separator>
                <q-item v-for="resource in resources" :key="resource.name" clickable tag="a" :href="resource.url" target="_blank">
                  <q-item-section avatar>
                    <q-icon color="info" name="link" />
                  </q-item-section>
                  <q-item-section>{{ resource.name }}</q-item-section>
                </q-item>
              </q-list>
            </q-card>
          </div>

        </div>
      </q-page>
    </q-page-container>
  </q-layout>
</template>
