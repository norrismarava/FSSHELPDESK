<script setup>
import { Head, Link, useForm } from "@inertiajs/vue3";
import { cn } from "@/lib/utils";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Checkbox } from "@/components/ui/checkbox";
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from "@/components/ui/card";

const form = useForm({
    name: "",
    email: "",
    password: "",
    password_confirmation: "",
    role: "technician",
    terms: false,
});

const submit = () => {
    form.post(route("register"), {
        onFinish: () => form.reset("password", "password_confirmation"),
    });
};
</script>

<template>
    <div
        class="flex min-h-svh w-full items-center justify-center p-6 md:p-10 bg-muted/20"
    >
        <Head title="Register" />
        <div class="w-full max-w-sm">
            <div :class="cn('flex flex-col gap-6')">
                <Card>
                    <CardHeader class="items-center text-center">
                        <Link href="/" class="mb-4">
                            <img
                                src="/assets/img/logo/logo-v2.png"
                                alt="Company Logo"
                                class="h-16 w-auto"
                            />
                        </Link>
                        <CardTitle class="text-xl"
                            >Create your account</CardTitle
                        >
                        <CardDescription>
                            Join us today to access all our services
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form @submit.prevent="submit">
                            <div class="grid gap-6">
                                <div class="grid gap-2">
                                    <Label for="name">Name</Label>
                                    <Input
                                        id="name"
                                        type="text"
                                        placeholder="John Doe"
                                        required
                                        v-model="form.name"
                                        autofocus
                                        :class="{
                                            'border-red-500': form.errors.name,
                                        }"
                                    />
                                    <div
                                        v-if="form.errors.name"
                                        class="text-sm text-red-500"
                                    >
                                        {{ form.errors.name }}
                                    </div>
                                </div>

                                <div class="grid gap-2">
                                    <Label for="email">Email</Label>
                                    <Input
                                        id="email"
                                        type="email"
                                        placeholder="m@example.com"
                                        required
                                        v-model="form.email"
                                        :class="{
                                            'border-red-500': form.errors.email,
                                        }"
                                    />
                                    <div
                                        v-if="form.errors.email"
                                        class="text-sm text-red-500"
                                    >
                                        {{ form.errors.email }}
                                    </div>
                                </div>

                                <div class="grid gap-2">
                                    <Label for="password">Password</Label>
                                    <Input
                                        id="password"
                                        type="password"
                                        required
                                        v-model="form.password"
                                        :class="{
                                            'border-red-500':
                                                form.errors.password,
                                        }"
                                    />
                                    <div
                                        v-if="form.errors.password"
                                        class="text-sm text-red-500"
                                    >
                                        {{ form.errors.password }}
                                    </div>
                                </div>

                                <div class="grid gap-2">
                                    <Label for="password_confirmation"
                                        >Confirm Password</Label
                                    >
                                    <Input
                                        id="password_confirmation"
                                        type="password"
                                        required
                                        v-model="form.password_confirmation"
                                        :class="{
                                            'border-red-500':
                                                form.errors
                                                    .password_confirmation,
                                        }"
                                    />
                                    <div
                                        v-if="form.errors.password_confirmation"
                                        class="text-sm text-red-500"
                                    >
                                        {{ form.errors.password_confirmation }}
                                    </div>
                                </div>

                                <div class="grid gap-2">
                                    <Label>Select Role</Label>
                                    <div
                                        class="flex flex-wrap gap-4 mt-1 justify-center"
                                    >
                                        <label
                                            class="flex items-center gap-2 cursor-pointer"
                                        >
                                            <input
                                                type="radio"
                                                class="rounded-full border-gray-300 text-primary shadow-sm focus:ring-primary"
                                                name="role"
                                                value="admin"
                                                v-model="form.role"
                                            />
                                            <span
                                                class="text-sm text-muted-foreground"
                                                >Admin</span
                                            >
                                        </label>
                                        <label
                                            class="flex items-center gap-2 cursor-pointer"
                                        >
                                            <input
                                                type="radio"
                                                class="rounded-full border-gray-300 text-primary shadow-sm focus:ring-primary"
                                                name="role"
                                                value="accounts"
                                                v-model="form.role"
                                            />
                                            <span
                                                class="text-sm text-muted-foreground"
                                                >Accounts</span
                                            >
                                        </label>
                                        <label
                                            class="flex items-center gap-2 cursor-pointer"
                                        >
                                            <input
                                                type="radio"
                                                class="rounded-full border-gray-300 text-primary shadow-sm focus:ring-primary"
                                                name="role"
                                                value="technician"
                                                v-model="form.role"
                                            />
                                            <span
                                                class="text-sm text-muted-foreground"
                                                >Technician</span
                                            >
                                        </label>
                                        <label
                                            class="flex items-center gap-2 cursor-pointer"
                                        >
                                            <input
                                                type="radio"
                                                class="rounded-full border-gray-300 text-primary shadow-sm focus:ring-primary"
                                                name="role"
                                                value="manager"
                                                v-model="form.role"
                                            />
                                            <span
                                                class="text-sm text-muted-foreground"
                                                >Manager</span
                                            >
                                        </label>
                                    </div>
                                    <div
                                        v-if="form.errors.role"
                                        class="text-sm text-red-500"
                                    >
                                        {{ form.errors.role }}
                                    </div>
                                </div>

                                <div class="flex items-center gap-2">
                                    <Checkbox
                                        id="terms"
                                        :checked="form.terms"
                                        @update:checked="
                                            (val) => (form.terms = val)
                                        "
                                        required
                                    />
                                    <Label
                                        for="terms"
                                        class="font-normal text-muted-foreground text-xs"
                                    >
                                        I agree to the
                                        <a
                                            href="#"
                                            class="underline hover:text-primary"
                                            >Terms of Service</a
                                        >
                                        and
                                        <a
                                            href="#"
                                            class="underline hover:text-primary"
                                            >Privacy Policy</a
                                        >
                                    </Label>
                                </div>
                                <div
                                    v-if="form.errors.terms"
                                    class="text-sm text-red-500"
                                >
                                    {{ form.errors.terms }}
                                </div>

                                <Button
                                    type="submit"
                                    class="w-full"
                                    :disabled="form.processing"
                                >
                                    Create Account
                                </Button>

                                <div class="text-center text-sm">
                                    Already have an account?
                                    <a
                                        :href="route('show.login')"
                                        class="underline underline-offset-4"
                                    >
                                        Sign in
                                    </a>
                                </div>
                            </div>
                        </form>
                    </CardContent>
                </Card>
            </div>
        </div>
    </div>
</template>
