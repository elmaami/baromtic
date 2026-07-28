@extends('layouts.app')

@section('title', 'Baromètre — ' . $periode)

@section('content')
<section class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-navy mb-6">Indicateurs — {{ $periode }}</h1>

    @if($valeurs->isEmpty())
        <p class="text-gray-600">Aucune valeur pour cette période.</p>
    @else
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b-2 border-navy">
                    <th class="py-2">Indicateur</th>
                    <th class="py-2">Opérateur</th>
                    <th class="py-2">Région</th>
                    <th class="py-2 text-right">Valeur</th>
                    <th class="py-2 text-right">n</th>
                </tr>
            </thead>
            <tbody>
                @foreach($valeurs as $v)
                    <tr class="border-b border-gray-200">
                        <td class="py-2">{{ $v->definition->libelle ?? '—' }}</td>
                        <td class="py-2">{{ $v->operateur->marque ?? 'Tous' }}</td>
                        <td class="py-2">{{ $v->region->nom ?? 'National' }}</td>
                        <td class="py-2 text-right">{{ $v->valeur }}</td>
                        <td class="py-2 text-right text-gray-500">{{ $v->n }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</section>
@endsection
