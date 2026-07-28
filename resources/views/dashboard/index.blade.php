@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<section class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold text-navy mb-6">Tableau de bord</h1>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-gray-50 rounded-lg p-6">
            <div class="text-3xl font-bold text-navy">{{ $stats['enquetes'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Enquêtes</div>
        </div>
        <div class="bg-gray-50 rounded-lg p-6">
            <div class="text-3xl font-bold text-navy">{{ $stats['operateurs'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Opérateurs</div>
        </div>
        <div class="bg-gray-50 rounded-lg p-6">
            <div class="text-3xl font-bold text-navy">{{ $stats['kpi_valeurs'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Valeurs KPI</div>
        </div>
        <div class="bg-gray-50 rounded-lg p-6">
            <div class="text-3xl font-bold text-navy">{{ $stats['reclamations'] }}</div>
            <div class="text-sm text-gray-500 mt-1">Réclamations</div>
        </div>
    </div>
</section>
@endsection
