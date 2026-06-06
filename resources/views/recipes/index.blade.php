@extends("layouts.app")

@section("title", "Catalogo de recetas")

@section("content")
    <header class="page-header">
        <h1>Catálogo de recetas</h1>
        <p>Listado de recetas registradas con su categoría, tiempo de preparación y chef asignado.</p>
    </header>

    <section class="card">
        <h2>Recetas registradas</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Tiempo de preparación</th>
                        <th>Chef</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recipes as $recipe)
                        <tr>
                            <td>{{ $recipe->title }}</td>
                            <td><span class="badge">{{ $recipe->category }}</span></td>
                            <td>{{ $recipe->preparation_time }} min</td>
                            <td>{{ $recipe->chef?->name ?? 'Sin chef asignado' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-message">
                                    No hay recetas registradas.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
