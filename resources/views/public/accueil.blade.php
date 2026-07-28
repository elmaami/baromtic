@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<section class="max-w-7xl mx-auto px-4 py-16 text-center">
    <h1 class="text-4xl font-bold text-navy mb-4">BAROMTIC</h1>
    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
        Le baromètre de satisfaction des utilisateurs de services de télécommunications
        mobiles au Sénégal. Des indicateurs fiables, publiés régulièrement.
    </p>
    <div class="mt-8">
        <a href="{{ route('barometre.index') }}"
           class="inline-block bg-teal text-white px-6 py-3 rounded-lg font-medium hover:bg-navy transition">
            Consulter le baromètre
        </a>
    </div>
</section>
@endsection
