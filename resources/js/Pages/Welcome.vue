<script setup lang="ts">
import { Head, Link, usePage } from "@inertiajs/vue3";
import { Button } from "@/components/ui/button";

const page = usePage();
</script>

<template>
    <Head title="Fiscal Support Helpdesk" />
    <section class="relative overflow-hidden bg-background">
        <!-- Gradient Background -->
        <div
            class="absolute inset-0 bg-gradient-to-b from-background via-background to-muted/30"
        />

        <!-- Decorative Grid Pattern (Optional) -->
        <div
            class="absolute inset-0 bg-grid-pattern opacity-[0.02] pointer-events-none"
        />

        <!-- Hero Content -->
        <div
            class="relative mx-auto max-w-6xl px-6 py-20 lg:py-28 flex flex-col items-center"
        >
            <!-- Navigation -->
            <nav class="flex justify-center items-center gap-4 mb-12 w-full">
                <template v-if="page.props.auth && page.props.auth.user">
                    <a :href="route('admin.index')">
                        <Button class="shadow-sm"> Go to Dashboard </Button>
                    </a>
                </template>
                <template v-else>
                    <a :href="route('show.login')">
                        <Button
                            variant="ghost"
                            class="text-muted-foreground hover:text-foreground"
                        >
                            Login
                        </Button>
                    </a>
                    <Link :href="route('show.register')">
                        <Button class="shadow-sm"> Register </Button>
                    </Link>
                </template>
            </nav>

            <!-- Hero Text Content -->
            <div class="text-center">
                <!-- Badge -->
                <div class="inline-flex items-center justify-center">
                    <div
                        class="inline-flex items-center rounded-full border border-border bg-card/50 backdrop-blur-sm px-4 py-1.5 text-xs font-medium text-muted-foreground shadow-sm mb-6"
                    >
                        <span
                            class="mr-2 h-1.5 w-1.5 rounded-full bg-primary animate-pulse"
                        />
                        Local Technician Operations Platform
                    </div>
                </div>

                <!-- Main Heading -->
                <h1
                    class="text-4xl md:text-5xl lg:text-6xl xl:text-7xl font-bold tracking-tight"
                >
                    Manage Jobs & Support Tickets
                    <span
                        class="block text-primary mt-2 bg-gradient-to-r from-primary to-primary/60 bg-clip-text text-transparent"
                    >
                        Without the Chaos
                    </span>
                </h1>

                <!-- Description -->
                <p
                    class="mt-6 max-w-2xl mx-auto text-base md:text-lg text-muted-foreground leading-relaxed"
                >
                    A local-first system built for technicians and support
                    teams. Track tickets, assign jobs, and stay productive — all
                    in one place.
                </p>

                <!-- Social Proof / Trust Indicators -->
                <div
                    class="mt-10 flex flex-wrap items-center justify-center gap-6 text-xs text-muted-foreground"
                >
                    <div class="flex items-center gap-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="14"
                            height="14"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path
                                d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10"
                            />
                        </svg>
                        <span>Secure & Private</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="14"
                            height="14"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z" />
                        </svg>
                        <span>Lightning Fast</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
/* Optional Grid Pattern */
.bg-grid-pattern {
    background-image:
        linear-gradient(to right, hsl(var(--border)) 1px, transparent 1px),
        linear-gradient(to bottom, hsl(var(--border)) 1px, transparent 1px);
    background-size: 4rem 4rem;
}
</style>
