<!DOCTYPE html>
<html>
<head>
    <title>Login Concesionario</title>
</head>
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<style>
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #0f172a;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #fff;
}

.card {
    background: #111827;
    padding: 40px;
    border-radius: 12px;
    width: 360px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.6);
}

.title {
    text-align: center;
    font-size: 22px;
    margin-bottom: 10px;
    font-weight: bold;
    letter-spacing: 1px;
}

.subtitle {
    text-align: center;
    font-size: 13px;
    color: #9ca3af;
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border: none;
    border-radius: 6px;
    outline: none;
    background: #1f2937;
    color: white;
}

input:focus {
    border: 1px solid #3b82f6;
}

button {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    border: none;
    border-radius: 6px;
    background: #3b82f6;
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #2563eb;
}

.error {
    background: #7f1d1d;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 10px;
    font-size: 13px;
    text-align: center;
}

.last {
    margin-top: 12px;
    font-size: 12px;
    color: #9ca3af;
    text-align: center;
}

</style>
<body>

<!DOCTYPE html>
<html>
<head>
    <title>Login Concesionario</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="card">

    <div class="title">Acceso concesionario</div>

@if(isset($ultimo))
    <div class="last">
        Último acceso: {{ $ultimo }}
    </div>
@endif

    @if(session('error'))
        <div class="error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/login">
        @csrf

        <input type="text" name="concesionario" placeholder="Nombre concesionario">

        <button type="submit">Acceder</button>
    </form>

    
    @if(isset($ultimo))
        <div class="last">
            Último acceso: {{ $ultimo }}
        </div>
    @endif

</div>

</body>
</html>

</body>
</html>