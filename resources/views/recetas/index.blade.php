<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Recetas - Examen</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            text-align: center;
        }
        
        .header h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .header p {
            color: #666;
            font-size: 1.1em;
        }
        
        .status {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }
        
        .sections {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 1.8em;
            border-bottom: 3px solid #667eea;
            padding-bottom: 10px;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        th {
            background-color: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .empty-message {
            color: #999;
            font-style: italic;
            text-align: center;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        
        .badge {
            display: inline-block;
            background-color: #764ba2;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 0.9em;
        }
        
        .footer {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            color: #666;
        }
        
        .info-box {
            background: #e7f3ff;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .info-box p {
            color: #333;
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍳 Sistema de Recetas</h1>
            <p>Examen - Base de datos configurada correctamente</p>
        </div>
        
        <div class="status">
            ✓ Base de datos conectada y migraciones ejecutadas correctamente
        </div>
        
        <div class="info-box">
            <p><strong>Estado del Sistema:</strong></p>
            <p>Las tablas 'chefs' y 'recipes' han sido creadas exitosamente.</p>
            <p>La conexión a MySQL está funcionando correctamente.</p>
        </div>
        
        <div class="sections">
            <div class="section">
                <h2>👨‍🍳 Chefs</h2>
                <div class="table-container">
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
                <p style="color: #999; font-size: 0.9em;">Total: {{ $chefs->count() }} chef(s)</p>
            </div>
            
            <div class="section">
                <h2>📖 Recetas</h2>
                <div class="table-container">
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
                <p style="color: #999; font-size: 0.9em;">Total: {{ $recipes->count() }} receta(s)</p>
            </div>
        </div>
        
        <div class="footer">
            <p>Sistema de Recetas - Examen Práctico</p>
            <p style="font-size: 0.9em; margin-top: 10px;">Tablas disponibles: chefs, recipes</p>
        </div>
    </div>
</body>
</html>
