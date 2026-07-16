@php
    $toneClasses = [
        'sky' => 'border-sky-200 bg-sky-50 text-sky-700 dark:border-sky-900/60 dark:bg-sky-950/30 dark:text-sky-300',
        'emerald' => 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/30 dark:text-emerald-300',
        'amber' => 'border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-900/60 dark:bg-amber-950/30 dark:text-amber-300',
        'rose' => 'border-rose-200 bg-rose-50 text-rose-700 dark:border-rose-900/60 dark:bg-rose-950/30 dark:text-rose-300',
        'cyan' => 'border-cyan-200 bg-cyan-50 text-cyan-700 dark:border-cyan-900/60 dark:bg-cyan-950/30 dark:text-cyan-300',
        'violet' => 'border-violet-200 bg-violet-50 text-violet-700 dark:border-violet-900/60 dark:bg-violet-950/30 dark:text-violet-300',
    ];
@endphp

<x-app-layout>
    <x-slot name="header">Guide utilisateur</x-slot>

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <div
        x-data="{
            search: '',
            sections: @js($toc),
            normalizedSearch() {
                return this.search.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, ' ').trim();
            },
            matches(section) {
                const query = this.normalizedSearch();
                return ! query || section.search.includes(query);
            },
            visibleSections() {
                return this.sections.filter((section) => this.matches(section));
            }
        }"
        class="mx-auto max-w-7xl space-y-6"
    >
        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-slate-950">
            <div class="grid gap-0 lg:grid-cols-[1fr_320px]">
                <div class="p-5 sm:p-6 lg:p-8">
                    <div class="mb-5 flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/30 dark:text-emerald-300">
                            GestStockDigit Pro v2.4
                        </span>
                        <span class="text-xs font-medium text-slate-500 dark:text-slate-400">Documentation opérationnelle</span>
                    </div>

                    <div class="max-w-3xl">
                        <h1 class="text-2xl font-bold tracking-normal text-slate-950 dark:text-white sm:text-3xl">
                            Guide utilisateur
                        </h1>
                        <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-300 sm:text-base">
                            Retrouvez les processus essentiels pour exploiter les ventes, les stocks, les achats, les caisses, les rapports et les paramètres de la plateforme.
                        </p>
                    </div>

                    <div class="mt-6 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 dark:border-white/10 dark:bg-white/5">
                            <div class="text-2xl font-bold text-slate-950 dark:text-white">{{ $sections->count() }}</div>
                            <div class="mt-1 text-xs font-medium uppercase text-slate-500 dark:text-slate-400">Sections</div>
                        </div>
                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 dark:border-white/10 dark:bg-white/5">
                            <div class="text-2xl font-bold text-slate-950 dark:text-white">ERP</div>
                            <div class="mt-1 text-xs font-medium uppercase text-slate-500 dark:text-slate-400">Stock et commerce</div>
                        </div>
                        <div class="rounded-lg border border-slate-200 bg-slate-50 p-4 dark:border-white/10 dark:bg-white/5">
                            <div class="text-2xl font-bold text-slate-950 dark:text-white">e-MECeF</div>
                            <div class="mt-1 text-xs font-medium uppercase text-slate-500 dark:text-slate-400">Facturation</div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-200 bg-slate-50 p-5 dark:border-white/10 dark:bg-white/[0.03] lg:border-l lg:border-t-0">
                    <label for="guide-search" class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Recherche</label>
                    <div class="relative mt-2">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                        <input
                            id="guide-search"
                            x-model="search"
                            type="search"
                            placeholder="Produit, caisse, API..."
                            class="w-full rounded-lg border-slate-200 bg-white py-2.5 pl-9 pr-3 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:border-white/10 dark:bg-slate-950 dark:text-white"
                        >
                    </div>
                    <p class="mt-3 text-xs text-slate-500 dark:text-slate-400">
                        <span x-text="visibleSections().length"></span> section(s) affichée(s)
                    </p>

                    <div class="mt-5 grid gap-2">
                        @foreach ($quickLinks as $link)
                            <a
                                href="#section-{{ $link['section'] }}"
                                class="group rounded-lg border p-3 transition hover:-translate-y-0.5 hover:shadow-sm {{ $toneClasses[$link['tone']] }}"
                            >
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-sm font-semibold">{{ $link['label'] }}</span>
                                    <svg class="h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M5 12h14"></path>
                                        <path d="m12 5 7 7-7 7"></path>
                                    </svg>
                                </div>
                                <div class="mt-1 text-xs opacity-80">{{ $link['caption'] }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-[280px_minmax(0,1fr)]">
            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="rounded-lg border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-slate-950">
                    <div class="border-b border-slate-200 px-4 py-3 dark:border-white/10">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Sommaire</div>
                    </div>
                    <nav class="max-h-[calc(100vh-180px)] overflow-y-auto p-2">
                        <template x-for="section in visibleSections()" :key="section.slug">
                            <a
                                :href="'#' + section.slug"
                                class="flex items-center gap-3 rounded-md px-3 py-2 text-sm text-slate-600 transition hover:bg-slate-100 hover:text-slate-950 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white"
                            >
                                <span class="flex h-6 w-7 shrink-0 items-center justify-center rounded-md bg-slate-100 text-xs font-bold text-slate-500 dark:bg-white/10 dark:text-slate-300" x-text="section.number"></span>
                                <span class="truncate" x-text="section.title"></span>
                            </a>
                        </template>
                    </nav>
                </div>
            </aside>

            <main class="min-w-0 rounded-lg border border-slate-200 bg-white shadow-sm dark:border-white/10 dark:bg-slate-950">
                @foreach ($sections as $section)
                    <section
                        id="{{ $section['slug'] }}"
                        x-show="matches(sections.find((item) => item.slug === '{{ $section['slug'] }}'))"
                        class="scroll-mt-24 border-b border-slate-200 px-5 py-7 last:border-b-0 dark:border-white/10 sm:px-7"
                    >
                        <div class="mb-5 flex items-start gap-4">
                            <span class="mt-0.5 flex h-9 w-10 shrink-0 items-center justify-center rounded-lg bg-slate-900 text-sm font-bold text-white dark:bg-white dark:text-slate-950">
                                {{ $section['number'] }}
                            </span>
                            <div class="min-w-0">
                                <h2 class="text-xl font-bold tracking-normal text-slate-950 dark:text-white">{{ $section['title'] }}</h2>
                                <a href="#{{ $section['slug'] }}" class="mt-1 inline-flex text-xs font-medium text-slate-400 hover:text-indigo-600 dark:hover:text-indigo-300">Lien direct</a>
                            </div>
                        </div>

                        <div class="guide-markdown max-w-none text-sm leading-6 text-slate-700 dark:text-slate-300
                            [&_a]:font-semibold [&_a]:text-indigo-600 [&_a:hover]:underline dark:[&_a]:text-indigo-300
                            [&_blockquote]:my-5 [&_blockquote]:rounded-lg [&_blockquote]:border-l-4 [&_blockquote]:border-amber-400 [&_blockquote]:bg-amber-50 [&_blockquote]:px-4 [&_blockquote]:py-3 [&_blockquote]:text-amber-900 dark:[&_blockquote]:bg-amber-950/30 dark:[&_blockquote]:text-amber-100
                            [&_code]:rounded [&_code]:bg-slate-100 [&_code]:px-1.5 [&_code]:py-0.5 [&_code]:text-[0.86em] [&_code]:font-semibold [&_code]:text-slate-900 dark:[&_code]:bg-white/10 dark:[&_code]:text-white
                            [&_h3]:mb-3 [&_h3]:mt-7 [&_h3]:text-base [&_h3]:font-bold [&_h3]:text-slate-950 dark:[&_h3]:text-white
                            [&_h4]:mb-2 [&_h4]:mt-5 [&_h4]:text-sm [&_h4]:font-bold [&_h4]:text-slate-900 dark:[&_h4]:text-slate-100
                            [&_hr]:my-6 [&_hr]:border-slate-200 dark:[&_hr]:border-white/10
                            [&_li]:my-1.5
                            [&_ol]:my-4 [&_ol]:list-decimal [&_ol]:space-y-1 [&_ol]:pl-6
                            [&_p]:my-4
                            [&_pre]:my-5 [&_pre]:overflow-x-auto [&_pre]:rounded-lg [&_pre]:bg-slate-950 [&_pre]:p-4 [&_pre]:text-sm [&_pre]:text-slate-100 [&_pre_code]:bg-transparent [&_pre_code]:p-0 [&_pre_code]:text-slate-100
                            [&_strong]:font-bold [&_strong]:text-slate-950 dark:[&_strong]:text-white
                            [&_table]:my-5 [&_table]:w-full [&_table]:min-w-[640px] [&_table]:border-collapse [&_tbody_tr:hover]:bg-slate-50 dark:[&_tbody_tr:hover]:bg-white/5
                            [&_td]:border-b [&_td]:border-slate-200 [&_td]:px-4 [&_td]:py-3 dark:[&_td]:border-white/10
                            [&_th]:border-b [&_th]:border-slate-200 [&_th]:bg-slate-50 [&_th]:px-4 [&_th]:py-3 [&_th]:text-left [&_th]:text-xs [&_th]:font-bold [&_th]:uppercase [&_th]:tracking-wide [&_th]:text-slate-500 dark:[&_th]:border-white/10 dark:[&_th]:bg-white/5 dark:[&_th]:text-slate-300
                            [&_ul]:my-4 [&_ul]:list-disc [&_ul]:space-y-1 [&_ul]:pl-6"
                        >
                            <div class="overflow-x-auto">
                                {!! $section['html'] !!}
                            </div>
                        </div>
                    </section>
                @endforeach

                <div x-cloak x-show="visibleSections().length === 0" class="px-5 py-16 text-center sm:px-7">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-lg bg-slate-100 text-slate-500 dark:bg-white/10 dark:text-slate-300">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.3-4.3"></path>
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-semibold text-slate-950 dark:text-white">Aucune section trouvée</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Essayez un autre mot-clé ou videz la recherche.</p>
                    <button type="button" x-on:click="search = ''" class="mt-4 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700 dark:bg-white dark:text-slate-950 dark:hover:bg-slate-200">
                        Réinitialiser
                    </button>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
