<!DOCTYPE html>
<html>
<head>
    <title>Alta coche</title>

    <style>

        body{
            background:#0f172a;
            font-family:Arial;
            color:white;
        }

        .container{
            width:600px;
            margin:50px auto;
        }

        .card{
            background:#111827;
            padding:30px;
            border-radius:12px;
        }

        label{
            display:block;
            margin-top:15px;
        }

        input,select{
            width:100%;
            padding:10px;
            border:none;
            border-radius:6px;
            margin-top:5px;
            background:#1f2937;
            color:white;
        }

        .btn{
            padding:10px 15px;
            border:none;
            border-radius:6px;
            cursor:pointer;
            font-weight:bold;
            color:white;
            text-decoration:none;
        }

        .btn-blue { background:#3b82f6; }
        .btn-red { background:#ef4444; }

        .actions{
            margin-top:20px;
            display:flex;
            justify-content:space-between;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="card">

        <h2>Alta de coche</h2>

        <form method="POST" action="/coches">

            @csrf

            <label>Modelo</label>
            <input type="text" name="modelo" required>

            <label>Unidades</label>
            <input type="number" name="unidades" required>

            <label>Concesionario</label>

            <select name="concesionario">
                @foreach($concesionarios as $c)
                    <option value="{{ $c }}">{{ $c }}</option>
                @endforeach
            </select>

            <div class="actions">

                <a href="/coches" class="btn btn-red">Volver</a>

                <button class="btn btn-blue">Guardar</button>

            </div>

        </form>

    </div>

</div>

</body>
</html>