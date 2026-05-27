<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }

        nav {
            background: #1F4E79;
            color: #fff;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav span { font-weight: bold; }
        nav a {
            color: #fff;
            text-decoration: none;
            font-size: 13px;
            border: 1px solid #fff;
            padding: 5px 12px;
            border-radius: 4px;
        }

        .container {
            max-width: 520px;
            margin: 30px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0,0,0,.1);
        }
        h2 { color: #1F4E79; margin-bottom: 24px; font-size: 20px; }

        label {
            display: block;
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: bold;
            color: #444;
        }
        input, select {
            width: 100%;
            padding: 9px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 6px;
            font-size: 14px;
        }
        input:focus, select:focus {
            outline: none;
            border-color: #1F4E79;
        }
        .hint {
            font-size: 12px;
            color: #888;
            margin-bottom: 12px;
        }
        .error-msg {
            color: #c00;
            font-size: 12px;
            margin-bottom: 10px;
        }
        .btn-row { display: flex; gap: 10px; margin-top: 8px; }
        .btn-guardar {
            flex: 1;
            padding: 10px;
            background: #1F4E79;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-guardar:hover { background: #163A5F; }
        .btn-cancelar {
            flex: 1;
            padding: 10px;
            background: #aaa;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
        }
        .btn-cancelar:hover { background: #888; }
    </style>
</head>
<body>
    <nav>
        <span>⚙️ Panel Administrador</span>
        <a href="/admin/usuarios">← Volver a lista</a>
    </nav>

    <div class="container">
        <h2>Editar Usuario</h2>

        <form method="POST" action="/admin/usuarios/{{ $usuario->id }}">
            @csrf
            @method('PUT')

            <label>Nombre completo</label>
            <input type="text" name="name" value="{{ old('name', $usuario->name) }}" required>
            @error('name')
                <div class="error-msg">{{ $message }}</div>
            @enderror

            <label>Nombre de usuario</label>
            <input type="text" name="username" value="{{ old('username', $usuario->username) }}" required>
            @error('username')
                <div class="error-msg">{{ $message }}</div>
            @enderror

            <label>Correo electrónico</label>
            <input type="email" name="email" value="{{ old('email', $usuario->email) }}" required>
            @error('email')
                <div class="error-msg">{{ $message }}</div>
            @enderror

            <label>Nueva contraseña</label>
            <input type="password" name="password">
            <p class="hint">Dejar vacío para mantener la contraseña actual.</p>

            <label>Rol</label>
            <select name="role">
                <option value="user"  {{ $usuario->role === 'user'  ? 'selected' : '' }}>Usuario</option>
                <option value="admin" {{ $usuario->role === 'admin' ? 'selected' : '' }}>Administrador</option>
            </select>

            <div class="btn-row">
                <button type="submit" class="btn-guardar">Actualizar</button>
                <a href="/admin/usuarios" class="btn-cancelar">Cancelar</a>
            </div>
        </form>
    </div>
</body>
</html>
