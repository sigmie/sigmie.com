<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '../Layouts/AppLayout.vue';
import InstallActions from '../components/InstallActions.vue';
import RelevanceStudio from '../components/RelevanceStudio.vue';
import ImageSearchDemo from '../components/ImageSearchDemo.vue';
import PlatformAndMcp from '../components/PlatformAndMcp.vue';

defineProps({
    title: String,
    initialRelevance: {
        type: Object,
        default: () => ({}),
    },
    initialClip: {
        type: Object,
        default: () => ({ query: 'Owl', results: [] }),
    },
    initialMcp: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head :title="title" />

    <AppLayout>
        <main>
            <section class="hero relative isolate overflow-hidden border-b border-black/10 dark:border-white/15">
                <div class="mx-auto max-w-site px-6 sm:px-10">
                    <div class="intro">
                        <h1 class="text-[clamp(2.5rem,12.5cqw,3.75rem)] sm:text-[clamp(3.05rem,6.45cqw,5.5rem)] leading-[1.01] font-semibold tracking-[-0.04em] text-[#141412] dark:text-white">
                            Search for<br />PHP and Rust<span class="text-magic-orange">.</span>
                        </h1>
                        <p class="mt-6 max-w-[29rem] text-[17px] leading-[1.55] text-muted-ink sm:text-[20px] dark:text-gray-300">
                            Use Sigmie to build keyword, vector, and hybrid search on Elasticsearch and OpenSearch.
                        </p>
                        <InstallActions class="mt-8" />
                    </div>
                </div>
                <img
                    src="/images/observatory.webp"
                    width="1774"
                    height="887"
                    alt=""
                    fetchpriority="high"
                    class="observatory pointer-events-none -z-10 select-none dark:invert dark:hue-rotate-180"
                />
            </section>

            <div class="mx-auto max-w-site px-6 sm:px-10">
                <RelevanceStudio :initial="initialRelevance" />
                <ImageSearchDemo :initial="initialClip" />
                <section id="rust" class="grid items-center gap-8 pt-16 lg:grid-cols-2 lg:gap-16">
                    <div>
                        <h2 class="text-[32px] leading-tight font-semibold tracking-[-0.04em] sm:text-[42px]">Sigmie for Rust</h2>
                        <p class="mt-3 max-w-lg leading-relaxed text-muted-ink dark:text-gray-300">
                            The native Rust crate works with Elasticsearch and OpenSearch.
                            This query searches for “Trail” and returns only products from Summit.
                        </p>
                        <p class="mt-3 text-sm text-muted-ink dark:text-gray-300">
                            Requires Rust 1.88 or later. Not yet published on crates.io.
                        </p>
                    </div>
                    <pre aria-label="Rust search example" tabindex="0" class="overflow-x-auto rounded-2xl border border-(--code-border) bg-(--code-bg) p-5 text-[13px] leading-6 text-(--code-fg) sm:p-8 sm:text-[15px]"><code>let results = catalog
    .search(<span class="text-(--code-string)">"Trail"</span>)
    .filter(<span class="text-(--code-string)">"brand:Summit"</span>)
    .get()
    .await?;</code></pre>
                </section>

                <PlatformAndMcp :initial-mcp="initialMcp" />

                <section class="flex flex-wrap items-center justify-between gap-8 border-t border-black/10 py-16 sm:py-24 dark:border-white/15">
                    <div>
                        <h2 class="text-[32px] leading-tight font-semibold tracking-[-0.04em] sm:text-[42px]">Use your own cluster.</h2>
                        <p class="mt-3 max-w-lg text-muted-ink dark:text-gray-300">
                            The PHP library supports Elasticsearch 7 to 9 and OpenSearch 2 to 3 on PHP 8.1 and up.
                        </p>
                    </div>
                    <InstallActions />
                </section>
            </div>
        </main>
    </AppLayout>
</template>

<style scoped>
/* Inertia resets the scroll position before jumping to a fragment. Two smooth scrolls can cancel each other. */
:global(html:has(#playground)) {
    scroll-behavior: auto;
}
.hero {
    container-type: inline-size;
    max-width: 1800px;
    margin-inline: auto;
}
.intro {
    padding-block: 3rem 1.5rem;
}
.observatory {
    width: 122%;
    max-width: none;
    margin-left: -22%;
    mask-image: linear-gradient(transparent, black 2%);
}
@container (min-width: 48rem) {
    .intro {
        max-width: 51%;
        padding-block: clamp(5rem, 7.5cqw, 9.5rem);
    }
    .observatory {
        position: absolute;
        inset: auto 0 0 auto;
        width: min(68%, 1120px);
        margin: 0;
        mask-image: linear-gradient(to right, transparent 9%, black 27%), linear-gradient(transparent, black 2%);
        mask-composite: intersect;
    }
}
</style>
