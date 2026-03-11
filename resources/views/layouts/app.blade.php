<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'Conseil Régional du N\'Zi - Site officiel de la région du N\'Zi, Côte d\'Ivoire')">
    <title>@yield('title', 'Conseil Régional') - Région du N'Zi</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Additional styles -->
    @stack('styles')
</head>
<body class="font-body text-gray-800 bg-gray-50 antialiased">
<!-- Top Bar -->
<div class="bg-gray-900 text-gray-300 text-sm py-2.5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div class="flex flex-wrap items-center gap-6">
                    <span class="flex items-center gap-2">
                        <x-heroicon-o-phone class="w-4 h-4 text-primary-500" />
                        {{ config('site.telephone', '+225 07 00 00 00 00') }}
                    </span>
                <span class="flex items-center gap-2">
                        <x-heroicon-o-envelope class="w-4 h-4 text-primary-500" />
                        {{ config('site.email', 'contact@region-nzi.ci') }}
                    </span>
                <span class="hidden md:flex items-center gap-2">
                        <x-heroicon-o-clock class="w-4 h-4 text-primary-500" />
                        Lun - Ven: 7h30 - 17h00
                    </span>
            </div>
            <div class="flex items-center gap-4">
                <a href="#" class="hover:text-primary-400 transition-colors" aria-label="Twitter">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                </a>
                <a href="#" class="hover:text-primary-400 transition-colors" aria-label="Facebook">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                </a>
                <a href="#" class="hover:text-primary-400 transition-colors" aria-label="YouTube">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Header -->
<header class="bg-white sticky top-0 z-50 shadow-sm" x-data="{ mobileMenuOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-primary-500 via-secondary-500 to-earth-500 rounded-xl flex items-center justify-center shadow-lg">
                    <span class="text-white font-display font-bold text-lg">N'Zi</span>
                </div>
                <div>
                    <h1 class="font-display text-xl font-bold text-gray-900 leading-tight">Région du N'Zi</h1>
                    <p class="text-sm text-gray-500">Conseil Régional</p>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-1">
                <a href="{{ route('home') }}" class="px-4 py-2 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all {{ request()->routeIs('home') ? 'text-primary-600 bg-primary-50' : '' }}">
                    Accueil
                </a>
                <a href="{{ route('institution') }}" class="px-4 py-2 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all {{ request()->routeIs('institution*') ? 'text-primary-600 bg-primary-50' : '' }}">
                    Institution
                </a>
                <a href="{{ route('articles.index') }}" class="px-4 py-2 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all {{ request()->routeIs('articles*') ? 'text-primary-600 bg-primary-50' : '' }}">
                    Actualités
                </a>
                <a href="{{ route('projets.index') }}" class="px-4 py-2 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all {{ request()->routeIs('projets*') ? 'text-primary-600 bg-primary-50' : '' }}">
                    Projets
                </a>
                <a href="{{ route('documents.index') }}" class="px-4 py-2 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all {{ request()->routeIs('documents*') ? 'text-primary-600 bg-primary-50' : '' }}">
                    Documents
                </a>
                <a href="{{ route('marches.index') }}" class="px-4 py-2 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all {{ request()->routeIs('marches*') ? 'text-primary-600 bg-primary-50' : '' }}">
                    Marchés Publics
                </a>
                <a href="{{ route('contact') }}" class="ml-4 px-6 py-2.5 bg-primary-500 text-white font-semibold rounded-lg hover:bg-primary-600 transition-all shadow-md hover:shadow-lg">
                    Contact
                </a>
            </nav>

            <!-- Mobile menu button -->
            <button @click="mobileMenuOpen = true" class="lg:hidden p-2 rounded-lg hover:bg-gray-100">
                <x-heroicon-o-bars-3 class="w-6 h-6" />
            </button>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div x-show="mobileMenuOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 lg:hidden">
        <div class="fixed inset-0 bg-black/50" @click="mobileMenuOpen = false"></div>
        <div class="fixed inset-y-0 right-0 w-80 bg-white shadow-2xl"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-x-full"
             x-transition:enter-end="translate-x-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-x-0"
             x-transition:leave-end="translate-x-full">
            <div class="p-6">
                <div class="flex justify-between items-center mb-8">
                    <span class="font-display font-bold text-lg">Menu</span>
                    <button @click="mobileMenuOpen = false" class="p-2 hover:bg-gray-100 rounded-lg">
                        <x-heroicon-o-x-mark class="w-6 h-6" />
                    </button>
                </div>
                <nav class="flex flex-col gap-2">
                    <a href="{{ route('home') }}" class="px-4 py-3 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all">Accueil</a>
                    <a href="{{ route('institution') }}" class="px-4 py-3 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all">Institution</a>
                    <a href="{{ route('articles.index') }}" class="px-4 py-3 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all">Actualités</a>
                    <a href="{{ route('projets.index') }}" class="px-4 py-3 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all">Projets</a>
                    <a href="{{ route('documents.index') }}" class="px-4 py-3 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all">Documents</a>
                    <a href="{{ route('marches.index') }}" class="px-4 py-3 text-gray-700 hover:text-primary-600 font-medium rounded-lg hover:bg-primary-50 transition-all">Marchés Publics</a>
                    <a href="{{ route('contact') }}" class="mt-4 px-6 py-3 bg-primary-500 text-white font-semibold rounded-lg hover:bg-primary-600 transition-all text-center">Contact</a>
                </nav>
            </div>
        </div>
    </div>
</header>

<!-- Flash Messages -->
@if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-400 p-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center">
                <x-heroicon-o-check-circle class="w-5 h-5 text-green-400 mr-3" />
                <p class="text-green-700">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-green-400 hover:text-green-600">
                <x-heroicon-o-x-mark class="w-5 h-5" />
            </button>
        </div>
    </div>
@endif

@if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-400 p-4" x-data="{ show: true }" x-show="show">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <div class="flex items-center">
                <x-heroicon-o-exclamation-circle class="w-5 h-5 text-red-400 mr-3" />
                <p class="text-red-700">{{ session('error') }}</p>
            </div>
            <button @click="show = false" class="text-red-400 hover:text-red-600">
                <x-heroicon-o-x-mark class="w-5 h-5" />
            </button>
        </div>
    </div>
@endif

<!-- Main Content -->
<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-gray-900 text-white pt-16 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
            <!-- Logo & Description -->
            <div class="lg:col-span-1">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-primary-500 via-secondary-500 to-earth-500 rounded-xl flex items-center justify-center">
                        <span class="text-white font-display font-bold">N'Zi</span>
                    </div>
                    <div>
                        <h3 class="font-display font-bold">Région du N'Zi</h3>
                        <p class="text-sm text-gray-500">Conseil Régional</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm leading-relaxed">
                    Le Conseil Régional du N'Zi œuvre pour le développement durable et la prospérité de la région, au service de tous les citoyens.
                </p>
            </div>

            <!-- Liens rapides -->
            <div>
                <h4 class="font-semibold text-primary-400 mb-5">Liens rapides</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Accueil</a></li>
                    <li><a href="{{ route('institution') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Institution</a></li>
                    <li><a href="{{ route('articles.index') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Actualités</a></li>
                    <li><a href="{{ route('projets.index') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Projets</a></li>
                    <li><a href="{{ route('documents.index') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Documents</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div>
                <h4 class="font-semibold text-primary-400 mb-5">Services</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('marches.index') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Marchés publics</a></li>
                    <li><a href="{{ route('documents.index', ['type' => 'formulaire']) }}" class="text-gray-400 hover:text-white transition-colors text-sm">Formulaires</a></li>
                    <li><a href="{{ route('evenements.index') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Événements</a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition-colors text-sm">Contact</a></li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4 class="font-semibold text-primary-400 mb-5">Contact</h4>
                <ul class="space-y-3 text-sm text-gray-400">
                    <li class="flex items-center gap-2">
                        <x-heroicon-o-envelope class="w-4 h-4 text-primary-500" />
                        contact@region-nzi.ci
                    </li>
                    <li class="flex items-center gap-2">
                        <x-heroicon-o-phone class="w-4 h-4 text-primary-500" />
                        +225 07 00 00 00 00
                    </li>
                    <li class="flex items-center gap-2">
                        <x-heroicon-o-map-pin class="w-4 h-4 text-primary-500" />
                        Dimbokro, Côte d'Ivoire
                    </li>
                    <li class="flex items-center gap-2">
                        <x-heroicon-o-clock class="w-4 h-4 text-primary-500" />
                        Lun - Ven: 7h30 - 17h00
                    </li>
                </ul>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} Conseil Régional du N'Zi - Côte d'Ivoire. Tous droits réservés.
            </p>
            <div class="flex items-center gap-4">
                <a href="#" class="text-gray-500 hover:text-primary-400 transition-colors text-sm">Mentions légales</a>
                <a href="#" class="text-gray-500 hover:text-primary-400 transition-colors text-sm">Politique de confidentialité</a>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button id="back-to-top"
        class="fixed bottom-8 right-8 w-12 h-12 bg-primary-500 text-white rounded-full shadow-lg hover:bg-primary-600 transition-all opacity-0 invisible z-50 flex items-center justify-center"
        x-data="{ show: false }"
        x-show="show"
        x-on:scroll.window="show = window.scrollY > 500"
        @click="window.scrollTo({ top: 0, behavior: 'smooth' })">
    <x-heroicon-o-arrow-up class="w-6 h-6" />
</button>

<!-- Alpine.js -->
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

@stack('scripts')
</body>
</html>
