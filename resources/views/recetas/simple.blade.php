<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Chefs y sus Recetas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f0f0f0;
        }
        h1 {
            color: #333;
        }
        .chef-section {
            background: white;
            margin: 20px 0;
            padding: 15px;
            border-left: 5px solid #007bff;
        }
        .chef-name {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }
        .chef-specialty {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .recetas-list {
            margin-left: 20px;
        }
        .receta-item {
            background: #f9f9f9;
            padding: 10px;
            margin: 8px 0;
            border-radius: 4px;
            font-size: 14px;
        }
        .receta-title {
            font-weight: bold;
            color: #333;
        }
        .receta-cat {
            display: inline-block;
            background: #e7f3ff;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
            margin-right: 10px;
            color: #0056b3;
        }
        .receta-time {
            display: inline-block;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <h1>Chefs y sus Recetas</h1>

    @foreach($chefs as $chef)
        <div class="chef-section">
            <div class="chef-name">{{ $chef->name }}</div>
            <div class="chef-specialty">Especialidad: {{ $chef->speciality }}</div>

            <div class="recetas-list">
                <strong>Recetas ({{ $chef->recipes->count() }}):</strong>
                @forelse($chef->recipes as $recipe)
                    <div class="receta-item">
                        <div class="receta-title">{{ $recipe->title }}</div>
                        <span class="receta-cat">{{ $recipe->category }}</span>
                        <span class="receta-time">{{ $recipe->preparation_time }} min</span>
                    </div>
                @empty
                    <p style="color: #999;">Sin recetas</p>
                @endforelse
            </div>
        </div>
    @endforeach

    <div style="margin-top: 40px; padding: 20px; background: white; border-radius: 4px;">
        <p><strong>Total de Chefs:</strong> {{ $chefs->count() }}</p>
        <p><strong>Total de Recetas:</strong> {{ $totalRecetas }}</p>
    </div>
</body>
</html>
