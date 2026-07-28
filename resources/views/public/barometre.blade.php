@extends('layouts.app')

@section('title', 'Baromètre')

@section('content')
<section class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-navy mb-6">Indicateurs publiés</h1>

    @if($periodes->isEmpty())
        <p class="text-gray-600">Aucun indicateur n'a encore été publié. Les premières données
        seront disponibles après la première campagne d'enquête (prévue en 2027).</p>
    @else
        <ul class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($periodes as $periode)
                <li>
                    <a href="{{ route('barometre.periode', $periode) }}"
                       class="block bg-gray-50 rounded-lg p-4 hover:bg-gray-100 text-center font-medium text-navy">
                        {{ $periode }}
                    </a>
                </li>
            @endforeach
        </ul>
    @endif
</section>
@endsection
