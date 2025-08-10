<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset(),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Confirm Password" />

        <div class="q-mb-md text-sm text-grey-7">
            This is a secure area of the application. Please confirm your password before continuing.
        </div>

        <form @submit.prevent="submit">
            <q-input
                filled
                type="password"
                v-model="form.password"
                label="Password"
                :error="form.errors.password ? true : false"
                :error-message="form.errors.password"
                class="q-mb-md"
            />

            <q-btn label="Confirm" type="submit" color="primary" class="full-width" :loading="form.processing" :disable="form.processing"/>
        </form>
    </GuestLayout>
</template>
