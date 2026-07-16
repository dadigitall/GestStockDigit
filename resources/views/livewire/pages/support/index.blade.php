<div class="max-w-4xl mx-auto space-y-8" x-data="{ activeFaq: null, activeCategory: null }">
    <!-- Header -->
    <div class="text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 shadow-lg shadow-indigo-500/30 mb-4">
            <svg class="w-8 h-8 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/>
                <path d="M12 17h.01"/>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-slate-900 dark:text-white">Centre d'aide</h1>
        <p class="mt-2 text-slate-500 dark:text-slate-400 max-w-xl mx-auto">
            Besoin d'aide ? Consultez la FAQ ci-dessous ou contactez notre équipe de support.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- FAQ -->
        <div class="lg:col-span-2 space-y-6">
            <h2 class="text-xl font-semibold text-slate-900 dark:text-white flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 15s1-1 4-1 5 2 8 2 4-1 4-1V3s-1 1-4 1-5-2-8-2-4 1-4 1z"/>
                    <line x1="4" x2="4" y1="22" y2="15"/>
                </svg>
                Foire aux questions
            </h2>

            <div class="space-y-4">
                @foreach($faqCategories as $catIndex => $category)
                    <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm overflow-hidden">
                        <button
                            @@click="activeCategory = activeCategory === {{ $catIndex }} ? null : {{ $catIndex }}"
                            class="w-full flex items-center justify-between px-5 py-4 text-left hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors"
                        >
                            <div class="flex items-center gap-3">
                                @php
                                    $icons = [
                                        'rocket' => 'M15 6v12a3 3 0 1 0 3-3H6a3 3 0 1 0 3 3V6a3 3 0 1 0-3 3h12a3 3 0 1 0-3-3',
                                        'package' => 'M16.5 9.4 7.55 4.24a1 1 0 0 0-1.1 0L4 5.73m13.5 3.67 2.95-1.73a1 1 0 0 0 0-1.74L16.5 3.2M16.5 9.4V21M4 5.73v9.54a1 1 0 0 0 .55.9l3 1.73M4 5.73l4.5 2.6M16.5 9.4l-4.5 2.6M16.5 21l-4.5-2.6m0 0L4 15.27m8.5 3.14 4.5 2.6M11.5 12.6l4.5 2.6M8.5 8.27l4.5 2.6',
                                        'shopping-cart' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13 5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4Zm-8 2a2 2 0 1 0 0 4 2 2 0 0 0 0-4Z',
                                        'truck' => 'M5 17h14M5 17a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm14 0a2 2 0 1 1-4 0 2 2 0 0 1 4 0ZM5 17V5h14v12M7 5h3v5H7V5Zm7-3v5h5',
                                        'users' => 'M12 4.354a4 4 0 1 1 0 5.292M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2M17 21h4v-2a4 4 0 0 0-4-4h-1M12 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z',
                                        'alert-circle' => 'M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z',
                                    ];
                                @endphp
                                <svg class="w-5 h-5 text-indigo-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="{{ $icons[$category['icon']] ?? $icons['alert-circle'] }}"/>
                                </svg>
                                <span class="font-medium text-slate-900 dark:text-white">{{ $category['name'] }}</span>
                            </div>
                            <svg
                                class="w-5 h-5 text-slate-400 transition-transform duration-200"
                                :class="{ 'rotate-180': activeCategory === {{ $catIndex }} }"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                            >
                                <polyline points="6 9 12 15 18 9"/>
                            </svg>
                        </button>

                        <div
                            x-show="activeCategory === {{ $catIndex }}"
                            x-collapse.duration.200ms
                            class="border-t border-slate-100 dark:border-slate-800"
                        >
                            <div class="divide-y divide-slate-100 dark:divide-slate-800">
                                @foreach($category['items'] as $itemIndex => $item)
                                    <div class="faq-item">
                                        <button
                                            @@click="activeFaq = activeFaq === '{{ $catIndex }}-{{ $itemIndex }}' ? null : '{{ $catIndex }}-{{ $itemIndex }}'"
                                            class="w-full flex items-center justify-between px-5 py-3.5 text-left hover:bg-slate-50 dark:hover:bg-slate-800/30 transition-colors"
                                        >
                                            <span class="text-sm font-medium text-slate-700 dark:text-slate-300 pr-4">{{ $item['q'] }}</span>
                                            <svg
                                                class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200"
                                                :class="{ 'rotate-180': activeFaq === '{{ $catIndex }}-{{ $itemIndex }}' }"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                            >
                                                <polyline points="6 9 12 15 18 9"/>
                                            </svg>
                                        </button>
                                        <div
                                            x-show="activeFaq === '{{ $catIndex }}-{{ $itemIndex }}'"
                                            x-collapse.duration.200ms
                                        >
                                            <div class="px-5 pb-4 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                                                {{ $item['r'] }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <p class="text-center text-sm text-slate-400 dark:text-slate-500 pt-2">
                Vous ne trouvez pas votre réponse ?
                <a href="{{ route('guide.index') }}" class="text-indigo-600 dark:text-indigo-400 hover:underline font-medium">
                    Consultez le guide utilisateur
                </a>
            </p>
        </div>

        <!-- Contact Form -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 shadow-sm p-5 sticky top-24">
                @if($submitted)
                    <div class="text-center py-8">
                        <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-emerald-100 dark:bg-emerald-900/30 mb-4">
                            <svg class="w-7 h-7 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-1">Message envoyé !</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Nous vous répondrons dans les plus brefs délais.</p>
                    </div>
                @else
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-white mb-4 flex items-center gap-2">
                        <svg class="w-5 h-5 text-indigo-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                        Nous contacter
                    </h3>
                    <form wire:submit="submit" class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Nom</label>
                            <input
                                id="name" type="text" wire:model="name"
                                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                placeholder="Votre nom"
                            >
                            @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Email</label>
                            <input
                                id="email" type="email" wire:model="email"
                                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                placeholder="votre@email.com"
                            >
                            @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="category" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Catégorie</label>
                            <select
                                id="category" wire:model="category"
                                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            >
                                <option value="">Sélectionnez...</option>
                                <option value="bug">Bug / Problème technique</option>
                                <option value="feature">Demande de fonctionnalité</option>
                                <option value="question">Question</option>
                                <option value="other">Autre</option>
                            </select>
                            @error('category') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Sujet</label>
                            <input
                                id="subject" type="text" wire:model="subject"
                                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                                placeholder="Objet du message"
                            >
                            @error('subject') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">Message</label>
                            <textarea
                                id="message" rows="4" wire:model="message"
                                class="w-full px-3 py-2 text-sm rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none"
                                placeholder="Décrivez votre problème ou votre question..."
                            ></textarea>
                            @error('message') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button
                            type="submit"
                            class="w-full px-4 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 rounded-lg transition-colors shadow-lg shadow-indigo-500/25"
                        >
                            Envoyer
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
