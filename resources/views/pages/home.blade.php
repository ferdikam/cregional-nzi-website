@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <!-- Hero Section -->
    <section class="relative min-h-[90vh] flex items-center bg-gradient-to-br from-gray-900 via-gray-800 to-gray-700 overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/4"></div>
        <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-secondary-500/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/4"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="text-white">
                    <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full border border-white/20 mb-6">
                        <span class="w-2 h-2 bg-secondary-400 rounded-full animate-pulse"></span>
                        <span class="text-sm font-medium">Bienvenue dans la Région du N'Zi</span>
                    </div>

                    <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-bold leading-tight mb-6">
                        Ensemble, bâtissons<br>
                        <span class="bg-gradient-to-r from-primary-400 to-primary-300 bg-clip-text text-transparent">l'avenir du N'Zi</span>
                    </h1>

                    <p class="text-xl text-gray-300 mb-8 max-w-xl leading-relaxed">
                        Le Conseil Régional du N'Zi œuvre pour le développement durable et la prospérité de notre région, au service de tous les citoyens.
                    </p>

                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('projets.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-primary-500 text-white font-semibold rounded-xl hover:bg-primary-600 transition-all shadow-lg hover:shadow-xl hover:-translate-y-1">
                            Découvrir nos projets
                            <x-heroicon-o-arrow-right class="w-5 h-5" />
                        </a>
                        <a href="{{ route('institution') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-transparent text-white font-semibold rounded-xl border-2 border-white/30 hover:bg-white hover:text-gray-800 transition-all">
                            Notre Institution
                        </a>
                    </div>
                </div>

                <!-- Hero Card -->
                <div class="hidden lg:block">
                    <div class="relative">
                        <div class="absolute -inset-1 bg-gradient-to-r from-primary-500 via-secondary-500 to-earth-500 rounded-3xl blur opacity-30"></div>
                        <div class="relative bg-white rounded-2xl p-8 shadow-2xl">
                            <div class="flex items-center gap-4 pb-6 border-b border-gray-100 mb-6">
                                <div class="w-14 h-14 bg-gradient-to-br from-primary-400 to-primary-600 rounded-xl flex items-center justify-center">
                                    <x-heroicon-o-chart-bar class="w-7 h-7 text-white" />
                                </div>
                                <div>
                                    <h3 class="font-display font-bold text-gray-800 text-lg">Région du N'Zi en chiffres</h3>
                                    <p class="text-gray-500 text-sm">Données clés {{ date('Y') }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-6">
                                <div class="text-center p-4 bg-gray-50 rounded-xl">
                                    <div class="font-display text-3xl font-bold text-gray-800">{{ $stats['projets'] }}</div>
                                    <div class="text-sm text-gray-500 mt-1">Projets actifs</div>
                                </div>
                                <div class="text-center p-4 bg-gray-50 rounded-xl">
                                    <div class="font-display text-3xl font-bold text-gray-800">150<span class="text-primary-500 text-xl">M</span></div>
                                    <div class="text-sm text-gray-500 mt-1">Budget FCFA</div>
                                </div>
                                <div class="text-center p-4 bg-gray-50 rounded-xl">
                                    <div class="font-display text-3xl font-bold text-gray-800">{{ $stats['membres'] }}</div>
                                    <div class="text-sm text-gray-500 mt-1">Conseillers</div>
                                </div>
                                <div class="text-center p-4 bg-gray-50 rounded-xl">
                                    <div class="font-display text-3xl font-bold text-gray-800">{{ $stats['commissions'] }}</div>
                                    <div class="text-sm text-gray-500 mt-1">Commissions</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="relative -mt-16 z-20 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto">
            <div class="bg-white rounded-2xl shadow-xl p-8 md:p-10">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                    <div class="text-center group">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-primary-400 to-primary-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <x-heroicon-o-building-office-2 class="w-8 h-8 text-white" />
                        </div>
                        <div class="font-display text-4xl font-bold text-gray-800">{{ $stats['projets'] }}</div>
                        <div class="text-gray-500 mt-1">Projets en cours</div>
                    </div>
                    <div class="text-center group">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-secondary-400 to-secondary-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <x-heroicon-o-currency-dollar class="w-8 h-8 text-white" />
                        </div>
                        <div class="font-display text-4xl font-bold text-gray-800">150<span class="text-2xl text-primary-500">M</span></div>
                        <div class="text-gray-500 mt-1">Budget {{ date('Y') }} (FCFA)</div>
                    </div>
                    <div class="text-center group">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-earth-400 to-earth-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <x-heroicon-o-user-group class="w-8 h-8 text-white" />
                        </div>
                        <div class="font-display text-4xl font-bold text-gray-800">{{ $stats['membres'] }}</div>
                        <div class="text-gray-500 mt-1">Membres du Conseil</div>
                    </div>
                    <div class="text-center group">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gradient-to-br from-blue-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                            <x-heroicon-o-rectangle-stack class="w-8 h-8 text-white" />
                        </div>
                        <div class="font-display text-4xl font-bold text-gray-800">{{ $stats['commissions'] }}</div>
                        <div class="text-gray-500 mt-1">Commissions</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Actualités Section -->
    <section class="py-20 md:py-28 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-12">
                <div>
                    <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-800 mb-2">Actualités à la une</h2>
                    <p class="text-gray-500 text-lg">Suivez les dernières actualités du Conseil Régional du N'Zi</p>
                </div>
                <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-primary-600 font-semibold hover:text-primary-700 transition-colors">
                    Toutes les actualités
                    <x-heroicon-o-arrow-right class="w-5 h-5" />
                </a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($articles as $article)
                    <article class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                        <div class="relative h-52 bg-gradient-to-br from-gray-100 to-gray-200">
                            @if($article->getFeaturedImageUrl('thumb'))
                                <img src="{{ $article->getFeaturedImageUrl('thumb') }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                            @else
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <x-heroicon-o-photo class="w-16 h-16 text-gray-300" />
                                </div>
                            @endif
                            @if($article->category)
                                <span class="absolute top-4 left-4 bg-primary-500 text-white text-xs font-semibold px-3 py-1.5 rounded-full uppercase tracking-wide">
                                    {{ $article->category->name }}
                                </span>
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-4 text-sm text-gray-500 mb-3">
                                <span class="flex items-center gap-1.5">
                                    <x-heroicon-o-calendar class="w-4 h-4" />
                                    {{ $article->published_at?->format('d M Y') }}
                                </span>
                            </div>
                            <h3 class="font-display text-xl font-bold text-gray-800 mb-3 leading-snug hover:text-primary-600 transition-colors">
                                <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                            </h3>
                            <p class="text-gray-500 mb-4 line-clamp-2">
                                {{ $article->excerpt ?: Str::limit(strip_tags($article->content), 120) }}
                            </p>
                            <a href="{{ route('articles.show', $article) }}" class="inline-flex items-center gap-2 text-primary-600 font-semibold text-sm hover:gap-3 transition-all">
                                Lire la suite
                                <x-heroicon-o-arrow-right class="w-4 h-4" />
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <x-heroicon-o-newspaper class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Aucune actualité pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Projets Section -->
    <section class="py-20 md:py-28 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="font-display text-3xl md:text-4xl font-bold text-gray-800 mb-3">Nos Projets</h2>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">Découvrez les projets de développement qui transforment la région du N'Zi</p>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($projets as $projet)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 hover:shadow-lg hover:-translate-y-2 transition-all duration-300">
                        <div class="h-40 bg-gradient-to-br from-primary-400 to-primary-600 flex items-center justify-center">
                            <span class="text-5xl">{{ $projet->category->getIcon() ? '🏗️' : '📋' }}</span>
                        </div>
                        <div class="p-5">
                            <span class="inline-block bg-primary-100 text-primary-800 text-xs font-semibold px-3 py-1 rounded-full mb-3">
                                {{ $projet->category->getLabel() }}
                            </span>
                            <h3 class="font-display text-lg font-bold text-gray-800 mb-2">{{ Str::limit($projet->title, 40) }}</h3>
                            <p class="text-gray-500 text-sm mb-4">{{ Str::limit($projet->description, 60) }}</p>

                            <div class="mb-4">
                                <div class="flex justify-between text-sm mb-2">
                                    <span class="text-gray-500">Avancement</span>
                                    <span class="font-bold text-secondary-600">{{ $projet->progress }}%</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-secondary-400 to-secondary-600 rounded-full" style="width: {{ $projet->progress }}%"></div>
                                </div>
                            </div>

                            <a href="{{ route('projets.show', $projet) }}" class="text-primary-600 font-semibold text-sm hover:text-primary-700">
                                Voir le projet →
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-4 text-center py-12">
                        <x-heroicon-o-briefcase class="w-16 h-16 text-gray-300 mx-auto mb-4" />
                        <p class="text-gray-500">Aucun projet pour le moment.</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('projets.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-primary-500 text-white font-semibold rounded-xl hover:bg-primary-600 transition-all shadow-lg hover:shadow-xl">
                    Voir tous les projets
                    <x-heroicon-o-arrow-right class="w-5 h-5" />
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-br from-gray-900 via-gray-800 to-gray-700 text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="font-display text-3xl md:text-4xl font-bold mb-6">Vous avez une question ?</h2>
            <p class="text-xl text-gray-300 mb-8">Notre équipe est à votre disposition pour répondre à toutes vos interrogations.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-primary-500 text-white font-semibold rounded-xl hover:bg-primary-600 transition-all">
                    Nous contacter
                    <x-heroicon-o-envelope class="w-5 h-5" />
                </a>
                <a href="{{ route('marches.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white/10 text-white font-semibold rounded-xl border border-white/20 hover:bg-white hover:text-gray-800 transition-all">
                    Marchés publics
                    <x-heroicon-o-document-text class="w-5 h-5" />
                </a>
            </div>
        </div>
    </section>
@endsection
