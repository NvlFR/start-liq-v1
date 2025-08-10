<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Log in" />

        <div v-if="status" class="q-mb-md">
             <q-banner inline-actions class="text-white bg-positive rounded-borders">
                {{ status }}
            </q-banner>
        </div>

        <form @submit.prevent="submit">
            <q-input
                filled
                v-model="form.email"
                label="Email"
                lazy-rules
                :error="form.errors.email ? true : false"
                :error-message="form.errors.email"
                class="q-mb-md"
            />

            <q-input
                filled
                type="password"
                v-model="form.password"
                label="Password"
                lazy-rules
                :error="form.errors.password ? true : false"
                :error-message="form.errors.password"
                class="q-mb-md"
            />

            <div class="q-mb-md">
                <q-checkbox v-model="form.remember" label="Remember me" />
            </div>

            <div class="flex items-center justify-end q-mb-md">
                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="text-sm text-grey-7 hover:text-grey-9 rounded-md"
                >
                    Forgot your password?
                </Link>
            </div>

            <q-btn label="Log in" type="submit" color="primary" class="full-width" :loading="form.processing" :disable="form.processing"/>

            <div class="flex items-center justify-center mt-4">
                <div class="border-t border-gray-300 flex-grow"></div>
                <span class="px-2 text-grey-5 text-sm">OR LOG IN WITH</span>
                <div class="border-t border-gray-300 flex-grow"></div>
            </div>

            <div class="flex items-center justify-center mt-4 space-x-2">
                <a :href="route('socialite.redirect', 'github')">
                    <q-btn fab-mini color="black" icon="code" />
                </a>
                <a :href="route('socialite.redirect', 'google')">
                    <q-btn fab-mini color="white" icon="img:https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" />
                </a>
            </div>

        </form>
    </GuestLayout>
</template>
