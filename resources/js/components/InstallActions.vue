<script setup>
import { Link } from '@inertiajs/vue3';
import { ArrowRightIcon } from '@heroicons/vue/20/solid';
import { CheckIcon, Square2StackIcon } from '@heroicons/vue/24/outline';
import { onUnmounted, ref } from 'vue';

const command = 'composer require sigmie/sigmie';
const copied = ref(false);
const failed = ref(false);
let timer;

const copy = async () => {
    failed.value = false;
    copied.value = false;
    try {
        await navigator.clipboard.writeText(command);
        copied.value = true;
        clearTimeout(timer);
        timer = setTimeout(() => {
            copied.value = false;
        }, 1600);
    } catch {
        failed.value = true;
    }
};

onUnmounted(() => clearTimeout(timer));
</script>

<template>
    <div class="flex flex-wrap items-center gap-3">
        <Link href="/docs/v2/quick-start" class="press inline-flex h-12 items-center gap-3 rounded-full bg-graphite px-6 text-[15px] font-medium text-white hover:bg-black dark:bg-white dark:text-black dark:hover:bg-gray-200">
            PHP quick start <ArrowRightIcon class="size-4" aria-hidden="true" />
        </Link>
        <button
            type="button"
            class="press inline-flex h-12 max-w-full items-center gap-2 rounded-full border border-black/15 bg-white px-3 font-mono text-[11px] min-[360px]:gap-3 min-[360px]:px-4 min-[360px]:text-[12px] hover:border-black/40 sm:text-[13px] dark:border-white/25 dark:bg-black dark:hover:border-white/50"
            :aria-label="`Copy ${command}`"
            @click="copy"
        >
            <span class="truncate"><span class="mr-2 hidden min-[360px]:inline text-orange-ink dark:text-[#ff7b47]" aria-hidden="true">$</span>{{ command }}</span>
            <CheckIcon v-if="copied" class="size-4 shrink-0 text-green-700 dark:text-green-400" aria-hidden="true" />
            <Square2StackIcon v-else class="size-4 shrink-0" aria-hidden="true" />
            <span class="sr-only" role="status">{{ copied ? 'Copied' : '' }}</span>
        </button>
        <p v-if="failed" class="basis-full text-sm" role="alert">Copy manually: <code class="select-all">{{ command }}</code></p>
    </div>
</template>
