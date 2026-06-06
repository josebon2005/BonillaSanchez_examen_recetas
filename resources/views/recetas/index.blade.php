@extends('layouts.app')

@section("title", "Registros")

@section("content")
    <header class="page-header">
        <h1>Sistema de Recetas</h1>
        <p>Visualización de los registros guardados en las tablas de chefs y recetas.</p>
    </header>

    <div class="grid">
        <section class="card">
            <h2>Chefs</h2>
            <div class="table-wrapper">
                @if($chefs->isEmpty())
                    <div class="empty-message">
                        No hay chefs registrados aún.
                    </div>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Especialidad</th>
                                <th>Creado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($chefs as $chef)
                                <tr>
                                    <td><span class="badge">{{ $chef->id }}</span></td>
                                    <td>{{ $chef->name }}</td>
                                    <td>{{ $chef->speciality }}</td>
                                    <td>{{ $chef->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
            <p class="summary">Total: {{ $chefs->count() }} chef(s)</p>
        </section>

        <section class="card">
            <h2>Recetas</h2>
            <div class="table-wrapper">
                @if($recipes->isEmpty())
                    <div class="empty-message">
                        No hay recetas registradas aún.
                    </div>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Categoría</th>
                                <th>Tiempo (min)</th>
                                <th>Chef ID</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recipes as $recipe)
                                <tr>
                                    <td><span class="badge">{{ $recipe->id }}</span></td>
                                    <td>{{ $recipe->title }}</td>
                                    <td>{{ $recipe->category }}</td>
                                    <td>{{ $recipe->preparation_time }}</td>
                                    <td>{{ $recipe->chef_id ?? 'Sin asignar' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
            <p class="summary">Total: {{ $recipes->count() }} receta(s)</p>
        </section>
    </div>
@endsection
