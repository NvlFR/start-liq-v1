<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(() => props.status === 'verification-link-sent');
</script>

<template>
    <GuestLayout>
        <Head title="Email Verification" />

        <div class="q-mb-md text-sm text-grey-7">
            Thanks for signing up! Before getting started, could you verify your email address by clicking on the
            link we just emailed to you? If you didn't receive the email, we will gladly send you another.
        </div>

        <div class="q-mb-md" v-if="verificationLinkSent">
            <q-banner inline-actions class="text-white bg-positive rounded-borders">
                A new verification link has been sent to the email address you provided during registration.
            </q-banner>
        </div>

        <form @submit.prevent="submit">
            <div class="q-mt-md flex items-center justify-between">
                <q-btn label="Resend Verification Email" type="submit" color="primary" :loading="form.processing" :disable="form.processing"/>

                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="underline text-sm text-grey-7 hover:text-grey-9 rounded-md"
                    >Log Out</Link
                >
            </div>
        </form>
    </GuestLayout>
</template>
