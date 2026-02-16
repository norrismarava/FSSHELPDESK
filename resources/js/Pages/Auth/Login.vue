<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { cn } from "@/lib/utils";
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';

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
    <div class="flex min-h-svh w-full items-center justify-center p-6 md:p-10 bg-muted/20">

        <Head title="Log in" />
        <div class="w-full max-w-sm">
            <div :class="cn('flex flex-col gap-6')">
                <Card>
                    <CardHeader class="items-center text-center">
                        <Link href="/" class="mb-4">
                            <img src="/assets/img/logo/logo-v2.png" alt="Company Logo" class="h-16 w-auto" />
                        </Link>
                        <CardTitle class="text-xl">Welcome Back</CardTitle>
                        <CardDescription>
                            Enter your email below to login to your account
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div v-if="status" class="mb-4 text-sm font-medium text-green-600 text-center">
                            {{ status }}
                        </div>

                        <form @submit.prevent="submit">
                            <div class="grid gap-6">
                                <div class="grid gap-2">
                                    <Label for="email">Email</Label>
                                    <Input id="email" type="email" placeholder="m@example.com" required
                                        v-model="form.email" :class="{ 'border-red-500': form.errors.email }" />
                                    <div v-if="form.errors.email" class="text-sm text-red-500">{{ form.errors.email }}
                                    </div>
                                </div>

                                <div class="grid gap-2">
                                    <div class="flex items-center">
                                        <Label for="password">Password</Label>
                                        <Link v-if="canResetPassword" :href="route('password.request')"
                                            class="ml-auto text-sm underline-offset-4 hover:underline">
                                            Forgot your password?
                                        </Link>
                                    </div>
                                    <Input id="password" type="password" required v-model="form.password"
                                        :class="{ 'border-red-500': form.errors.password }" />
                                    <div v-if="form.errors.password" class="text-sm text-red-500">{{
                                        form.errors.password }}</div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <Checkbox id="remember" :checked="form.remember"
                                        @update:checked="(val) => form.remember = val" />
                                    <Label for="remember" class="font-normal text-muted-foreground">Remember me</Label>
                                </div>

                                <Button type="submit" class="w-full" :disabled="form.processing">
                                    Login
                                </Button>

                                <div class="text-center text-sm">
                                    Don't have an account?
                                    <Link :href="route('show.register')" class="underline underline-offset-4">
                                        Sign up
                                    </Link>
                                </div>
                            </div>
                        </form>
                    </CardContent>
                </Card>
                <div
                    class="text-balance text-center text-xs text-muted-foreground [&_a]:underline [&_a]:underline-offset-4 [&_a]:hover:text-primary">
                    By clicking continue, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy
                        Policy</a>.
                </div>
            </div>
        </div>
    </div>
</template>
