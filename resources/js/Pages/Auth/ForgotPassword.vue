<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Forgot Password" />

        <div class="q-mb-md text-sm text-grey-7">
            Forgot your password? No problem. Just let us know your email address and we will email you a password
            reset link that will allow you to choose a new one.
        </div>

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
                :error="form.errors.email ? true : false"
                :error-message="form.errors.email"
                class="q-mb-md"
            />
            <q-btn label="Email Password Reset Link" type="submit" color="primary" class="full-width" :loading="form.processing" :disable="form.processing"/>
        </form>
    </GuestLayout>
</template>
