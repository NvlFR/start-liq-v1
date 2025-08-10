<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Reset Password" />

        <form @submit.prevent="submit">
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

            <q-btn label="Reset Password" type="submit" color="primary" class="full-width" :loading="form.processing" :disable="form.processing"/>
        </form>
    </GuestLayout>
</template>
