<script setup>
import { Head, Link } from "@inertiajs/vue3";
import { ref, onMounted } from "vue";

// Data untuk ditampilkan di halaman
const features = [
    {
        title: "Struktur LIQ yang Ramping",
        description: "Laravel, Inertia, Quasar terintegrasi dengan sempurna",
        icon: "architecture",
    },
    {
        title: "Otentikasi Siap Pakai",
        description: "Login & Register dari Breeze sudah dikonfigurasi",
        icon: "security",
    },
    {
        title: "Komponen UI Profesional",
        description: "UI yang lengkap dan modern dari Quasar Framework",
        icon: "palette",
    },
    {
        title: "Build Tool Modern",
        description: "Super cepat dan efisien dengan Vite",
        icon: "speed",
    },
];

const technologies = [
    { name: "Laravel", description: "PHP Framework", color: "red-6" },
    { name: "Vue.js", description: "Frontend Framework", color: "green-6" },
    { name: "Inertia.js", description: "SPA Adapter", color: "purple-6" },
    { name: "Quasar", description: "Vue Components", color: "blue-6" },
    { name: "Vite", description: "Build Tool", color: "orange-6" },
];

const resources = [
    {
        name: "Dokumentasi Laravel",
        url: "https://laravel.com/docs",
        icon: "description",
    },
    {
        name: "Dokumentasi Vue.js",
        url: "https://vuejs.org/guide/introduction.html",
        icon: "description",
    },
    {
        name: "Dokumentasi Inertia.js",
        url: "https://inertiajs.com/",
        icon: "description",
    },
    {
        name: "Dokumentasi Quasar",
        url: "https://quasar.dev/",
        icon: "description",
    },
    {
        name: "Dokumentasi Vite",
        url: "https://vitejs.dev/guide/",
        icon: "description",
    },
];

// Animasi scroll
const animatedElements = ref([]);

onMounted(() => {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add(
                        "animate__animated",
                        "animate__fadeInUp"
                    );
                    observer.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.1,
        }
    );

    document.querySelectorAll(".animate-on-scroll").forEach((el) => {
        observer.observe(el);
    });
});
</script>

<template>
  <Head title="Welcome to LIQ FTR" />

  <q-layout view="lHh lpr lFf">
    <!-- Header dengan gradient dan shadow -->
    <q-header
      elevated
      class="bg-gradient-to-r from-primary to-secondary text-white shadow-lg"
      style="background: linear-gradient(135deg, #1976d2 0%, #42a5f5 100%);"
    >
      <q-toolbar class="q-py-sm">
        <q-toolbar-title class="flex items-center">
          <q-avatar size="40px" class="q-mr-md">
            <img src="https://cdn.quasar.dev/logo-v2/svg/logo-mono-white.svg">
          </q-avatar>
          <div>
            <div class="text-h6 text-weight-medium">LIQ FTR</div>
            <div class="text-caption opacity-80">Starter Kit</div>
          </div>
        </q-toolbar-title>

        <div class="flex items-center q-gutter-sm">
          <div v-if="$page.props.auth.user">
            <Link :href="route('dashboard')">
              <q-btn
                unelevated
                rounded
                padding="sm lg"
                class="bg-white text-primary text-weight-medium"
                label="Dashboard"
              />
            </Link>
          </div>
          <div v-else class="flex q-gutter-sm">
            <Link :href="route('login')">
              <q-btn
                flat
                rounded
                padding="sm lg"
                class="text-white border-white"
                style="border: 1px solid rgba(255,255,255,0.3);"
                label="Login"
              />
            </Link>
            <Link :href="route('register')">
              <q-btn
                unelevated
                rounded
                padding="sm lg"
                class="bg-white text-primary text-weight-medium"
                label="Register"
              />
            </Link>
          </div>
        </div>
      </q-toolbar>
    </q-header>

    <q-page-container>
      <q-page>
        <!-- Hero Section dengan gradient background -->
        <div class="hero-section relative-position overflow-hidden flex flex-center">
          <div class="absolute-full bg-gradient-to-br from-blue-50 to-indigo-100"></div>

          <!-- Animasi floating circles -->
          <div class="floating-circles">
            <div class="circle circle-1"></div>
            <div class="circle circle-2"></div>
            <div class="circle circle-3"></div>
          </div>

          <div class="relative-position q-pa-xl text-center full-width">
            <div class="container-lg q-mx-auto animate-on-scroll" style="animation-delay: 0.1s;">
              <div class="q-mb-lg flex flex-center">
                <q-avatar
                  size="120px"
                  class="q-mb-md animate__animated animate__pulse animate__infinite"
                  style="animation-duration: 3s;"
                >
                  <img src="https://cdn.quasar.dev/logo-v2/svg/logo.svg">
                </q-avatar>
              </div>

              <h1 class="text-h2 text-weight-light text-grey-8 q-mb-md">
                Selamat Datang di
                <span class="text-weight-bold text-primary animate__animated animate__pulse"
                      style="animation-duration: 2s; animation-iteration-count: infinite;">
                  LIQ FTR
                </span>
              </h1>

              <p class="text-h6 text-grey-6 text-weight-light q-mb-xl max-width-md q-mx-auto">
                Starter Kit lengkap dan modern untuk membangun aplikasi web dengan Laravel, Inertia.js, dan Quasar Framework
              </p>

              <div v-if="!$page.props.auth.user" class="q-gutter-md flex flex-center">
                <Link :href="route('register')">
                  <q-btn
                    unelevated
                    rounded
                    size="lg"
                    padding="md xl"
                    class="bg-primary text-white text-weight-medium shadow-2 hover-scale"
                    label="Mulai Sekarang"
                  />
                </Link>
                <Link :href="route('login')">
                  <q-btn
                    flat
                    rounded
                    size="lg"
                    padding="md xl"
                    class="text-primary text-weight-medium hover-scale"
                    label="Login"
                  />
                </Link>
              </div>
            </div>
          </div>
        </div>

        <!-- Content Section -->
        <div class="q-pa-xl">
          <div class="container-lg q-mx-auto">

            <!-- Features Section -->
            <div class="q-mb-xl">
              <div class="text-center q-mb-lg animate-on-scroll" style="animation-delay: 0.2s;">
                <h2 class="text-h4 text-weight-light text-grey-8 q-mb-sm">Fitur Unggulan</h2>
                <p class="text-subtitle1 text-grey-6">Semua yang Anda butuhkan untuk memulai proyek modern</p>
              </div>

              <div class="row q-col-gutter-lg justify-center">
                <div
                  v-for="(feature, index) in features"
                  :key="feature.title"
                  class="col-12 col-sm-6 col-lg-3"
                >
                  <q-card
                    flat
                    bordered
                    class="feature-card full-height q-pa-lg text-center hover-lift animate-on-scroll"
                    :style="`border-radius: 16px; transition: all 0.3s ease; animation-delay: ${0.3 + index * 0.1}s;`"
                  >
                    <q-icon
                      :name="feature.icon"
                      size="48px"
                      class="text-primary q-mb-md"
                    />
                    <div class="text-h6 text-weight-medium text-grey-8 q-mb-sm">
                      {{ feature.title }}
                    </div>
                    <div class="text-body2 text-grey-6">
                      {{ feature.description }}
                    </div>
                  </q-card>
                </div>
              </div>
            </div>

            <!-- Technologies Section -->
            <div class="q-mb-xl">
              <div class="text-center q-mb-lg animate-on-scroll" style="animation-delay: 0.2s;">
                <h2 class="text-h4 text-weight-light text-grey-8 q-mb-sm">Teknologi Modern</h2>
                <p class="text-subtitle1 text-grey-6">Dibangun dengan stack teknologi terdepan</p>
              </div>

              <div class="row q-col-gutter-md justify-center">
                <div
                  v-for="(tech, index) in technologies"
                  :key="tech.name"
                  class="col-auto animate-on-scroll"
                  :style="`animation-delay: ${0.3 + index * 0.1}s;`"
                >
                  <q-chip
                    :color="tech.color"
                    text-color="white"
                    size="lg"
                    class="q-pa-md text-weight-medium shadow-2 hover-scale"
                    style="border-radius: 12px; transition: all 0.3s ease;"
                  >
                    <div class="column items-center q-gutter-xs">
                      <div class="text-body1">{{ tech.name }}</div>
                      <div class="text-caption opacity-80">{{ tech.description }}</div>
                    </div>
                  </q-chip>
                </div>
              </div>
            </div>

            <!-- Resources Section -->
            <div>
              <div class="text-center q-mb-lg animate-on-scroll" style="animation-delay: 0.2s;">
                <h2 class="text-h4 text-weight-light text-grey-8 q-mb-sm">Dokumentasi</h2>
                <p class="text-subtitle1 text-grey-6">Pelajari lebih lanjut tentang teknologi yang digunakan</p>
              </div>

              <div class="row q-col-gutter-md justify-center animate-on-scroll" style="animation-delay: 0.3s;">
                <div class="col-12 col-md-8 col-lg-6">
                  <q-list
                    bordered
                    class="rounded-borders shadow-2"
                    style="border-radius: 16px;"
                  >
                    <q-item
                      v-for="(resource, index) in resources"
                      :key="resource.name"
                      clickable
                      tag="a"
                      :href="resource.url"
                      target="_blank"
                      class="resource-item q-pa-lg hover-scale"
                      :class="{ 'border-top': index > 0 }"
                      style="transition: all 0.3s ease;"
                    >
                      <q-item-section avatar>
                        <q-avatar
                          size="40px"
                          class="bg-grey-100 text-primary"
                        >
                          <q-icon :name="resource.icon" />
                        </q-avatar>
                      </q-item-section>

                      <q-item-section>
                        <q-item-label class="text-weight-medium text-grey-8">
                          {{ resource.name }}
                        </q-item-label>
                        <q-item-label caption class="text-grey-6">
                          Pelajari selengkapnya
                        </q-item-label>
                      </q-item-section>

                      <q-item-section side>
                        <q-icon name="open_in_new" class="text-grey-5" />
                      </q-item-section>
                    </q-item>
                  </q-list>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="bg-grey-100 q-pa-lg text-center animate-on-scroll" style="animation-delay: 0.2s;">
          <div class="text-body2 text-grey-6">
            © 2024 LIQ FTR Starter Kit. Dibuat dengan ❤️ menggunakan Laravel, Inertia.js & Quasar
          </div>
        </div>
      </q-page>
    </q-page-container>
  </q-layout>
</template>

<style scoped>
/* Hero Section */
.hero-section {
  min-height: 100vh;
  display: flex;
  align-items: center;
}

/* Floating circles animation */
.floating-circles {
  position: absolute;
  width: 100%;
  height: 100%;
  overflow: hidden;
  z-index: 0;
}

.circle {
  position: absolute;
  border-radius: 50%;
  background: rgba(25, 118, 210, 0.1);
  animation: float 15s infinite linear;
}

.circle-1 {
  width: 300px;
  height: 300px;
  top: -100px;
  left: -100px;
  animation-delay: 0s;
}

.circle-2 {
  width: 200px;
  height: 200px;
  bottom: -50px;
  right: -50px;
  animation-delay: 2s;
}

.circle-3 {
  width: 150px;
  height: 150px;
  top: 30%;
  right: 20%;
  animation-delay: 4s;
}

@keyframes float {
  0% { transform: translateY(0) rotate(0deg); }
  50% { transform: translateY(-20px) rotate(180deg); }
  100% { transform: translateY(0) rotate(360deg); }
}

/* Animations */
.animate-on-scroll {
  opacity: 0;
  transform: translateY(20px);
  animation: fadeInUp 0.6s forwards;
}

@keyframes fadeInUp {
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Hover effects */
.hover-scale {
  transition: all 0.3s ease;
}
.hover-scale:hover {
  transform: scale(1.05);
}

.feature-card {
  transform: translateY(0);
  box-shadow: 0 4px 16px rgba(0,0,0,0.05);
  transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.feature-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 12px 32px rgba(0,0,0,0.15) !important;
}

.resource-item:hover {
  background-color: rgba(25, 118, 210, 0.02);
  padding-left: 24px !important;
  transform: translateX(5px);
}

/* Utility classes */
.container-lg {
  max-width: 1200px;
}

.max-width-md {
  max-width: 600px;
}

.border-top {
  border-top: 1px solid rgba(0,0,0,0.06);
}

/* Responsive adjustments */
@media (max-width: 600px) {
  .hero-section {
    min-height: 80vh;
  }

  .text-h2 {
    font-size: 1.8rem !important;
  }

  .text-h6 {
    font-size: 1.1rem !important;
  }

  .q-pa-xl {
    padding: 1.5rem !important;
  }

  .feature-card {
    margin-bottom: 1rem;
  }
}
</style>


