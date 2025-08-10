<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <form @submit.prevent="submit">
            <q-input
                filled
                v-model="form.name"
                label="Name"
                :error="form.errors.name ? true : false"
                :error-message="form.errors.name"
                class="q-mb-md"
            />
            <q-input
                filled
                v-model="form.email"
                label="Email"
                :error="form.errors.email ? true : false"
                :error-message="form.errors.email"
                class="q-mb-md"
            />
            <q-input
                filled
                type="password"
                v-model="form.password"
                label="Password"
                :error="form.errors.password ? true : false"
                :error-message="form.errors.password"
                class="q-mb-md"
            />
            <q-input
                filled
                type="password"
                v-model="form.password_confirmation"
                label="Confirm Password"
                class="q-mb-md"
            />

            <div class="flex items-center justify-end q-mt-md q-mb-md">
                <Link
                    :href="route('login')"
                    class="text-sm text-grey-7 hover:text-grey-9 rounded-md"
                >
                    Already registered?
                </Link>
            </div>

            <q-btn label="Register" type="submit" color="primary" class="full-width" :loading="form.processing" :disable="form.processing"/>

            <div class="flex items-center justify-center mt-4">
                <div class="border-t border-gray-300 flex-grow"></div>
                <span class="px-2 text-grey-5 text-sm">OR REGISTER WITH</span>
                <div class="border-t border-gray-300 flex-grow"></div>
            </div>

            <div class="flex items-center justify-center mt-4 space-x-2">
                <a :href="route('socialite.redirect', 'github')">
                    <q-btn fab-mini color="black" icon="code" />
                </a>
                <a :href="route('socialite.redirect', 'google')">
                    <q-btn fab-mini color="red" icon="img:https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" />
                </a>
            </div>
        </form>
    </GuestLayout>
</template>
