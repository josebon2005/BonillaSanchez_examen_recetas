@extends('layouts.app')

@section("title", "Chefs y recetas")

@section("content")
    <header class="page-header">
        <h1>Chefs y sus Recetas</h1>
        <p>Listado de chefs con las recetas asociadas a cada registro.</p>
    </header>

    <div class="chef-list">
        @forelse($chefs as $chef)
            <section class="chef-item">
                <div class="chef-name">{{ $chef->name }}</div>
                <p class="muted">Especialidad: {{ $chef->speciality }}</p>

                <div class="recipe-list">
                    <strong>Recetas ({{ $chef->recipes->count() }}):</strong>
                    @forelse($chef->recipes as $recipe)
                        <article class="recipe-item">
                            <div class="recipe-title">{{ $recipe->title }}</div>
                            <div class="recipe-meta">
                                <span class="badge">{{ $recipe->category }}</span>
                                <span class="muted">{{ $recipe->preparation_time }} min</span>
                            </div>
                        </article>
                    @empty
                        <p class="muted">Sin recetas</p>
                    @endforelse
                </div>
            </section>
        @empty
            <div class="empty-message">
                No hay chefs registrados aún.
            </div>
        @endforelse
    </div>

    <div class="totals">
        <p><strong>Total de Chefs:</strong> {{ $chefs->count() }}</p>
        <p><strong>Total de Recetas:</strong> {{ $totalRecetas }}</p>
    </div>
@endsection
