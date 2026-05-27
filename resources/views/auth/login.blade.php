<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card {
            background: #fff;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,.15);
            width: 360px;
        }
        h2 {
            text-align: center;
            margin-bottom: 6px;
            color: #1F4E79;
            font-size: 22px;
        }
        .subtitulo {
            text-align: center;
            font-size: 13px;
            color: #777;
            margin-bottom: 28px;
        }
        label {
            display: block;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: bold;
            color: #444;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        input:focus {
            outline: none;
            border-color: #1F4E79;
        }
        button {
            width: 100%;
            padding: 11px;
            background: #1F4E79;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover { background: #163A5F; }
        .error {
            background: #ffe0e0;
            color: #c00;
            padding: 10px 12px;
            border-radius: 4px;
            font-size: 13px;
            margin-bottom: 14px;
        }
    </style>
</head>
<body>
    <div class="card">
        <h2>Sistema de Gestión</h2>
        <p class="subtitulo">Andrei Gabriel Rada Brun</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="/login">
            @csrf
            <label>Usuario</label>
            <input type="text" name="username" value="{{ old('username') }}" required autofocus>

            <label>Contraseña</label>
            <input type="password" name="password" required>

            <button type="submit">Ingresar</button>
        </form>
    </div>
</body>
</html>
