{{-- Header temporaire — remplacez par le header de votre thème ThemeForest --}}
<header class="bg-navy text-white">
    <nav class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
        <a href="{{ route('accueil') }}" class="text-xl font-bold">BAROMTIC</a>
        <div class="space-x-4 text-sm">
            <a href="{{ route('barometre.index') }}" class="hover:text-mint">Baromètre</a>
            @auth
                <a href="{{ route('dashboard') }}" class="hover:text-mint">Tableau de bord</a>
            @else
                <a href="{{ route('login') }}" class="hover:text-mint">Connexion</a>
            @endauth
        </div>
    </nav>
</header>
