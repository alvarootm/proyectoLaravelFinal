<!DOCTYPE html>
<html>
<head>
    <title>Listado coches</title>

    <style>
        .container {
            width: 900px;
            margin: auto;
        }

        .header {
            background: #111827;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        body {
            background: #0f172a;
            font-family: Arial;
        }

        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            color: white;
            text-decoration: none;
            margin-left: 5px;
        }

        .btn-blue { background: #3b82f6; }
        .btn-red { background: #ef4444; }
        .btn-gray { background: #374151; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #111827;
            color: white;
            border-radius: 12px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            text-align: center;
        }

        th { background: #1f2937; }

        tr:nth-child(even) { background: #0f172a; }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <h2>Concesionario: {{ $concesionario }}</h2>

        <div>
            <a class="btn btn-gray" href="/coches?filtro=todos">Todos</a>
            <a class="btn btn-gray" href="/coches?filtro=mios">Mis coches</a>
            <a class="btn btn-blue" href="/coches/create">+ Alta</a>
            <a class="btn btn-red" href="/logout">Salir</a>
        </div>

    </div>

    <table>

        <tr>
            <th>ID</th>
            <th>Modelo</th>
            <th>Unidades</th>
            <th>Concesionario</th>
            <th>Acción</th>
        </tr>

        @foreach($coches as $coche)
        <tr>
            <td>{{ $coche->id }}</td>
            <td>{{ $coche->modelo }}</td>
            <td>{{ $coche->unidades }}</td>
            <td>{{ $coche->concesionario }}</td>
            <td>
                <form method="POST" action="{{ route('coches.destroy', $coche->id) }}">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-red">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</body>
</html>