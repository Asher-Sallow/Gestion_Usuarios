<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; }

        nav {
            background: #2E7D32;
            color: #fff;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav span { font-weight: bold; }
        nav form button {
            background: none;
            border: 1px solid #fff;
            color: #fff;
            padding: 6px 14px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }
        nav form button:hover { background: rgba(255,255,255,.15); }

        .container {
            max-width: 480px;
            margin: 40px auto;
            background: #fff;
            padding: 32px;
            border-radius: 8px;
            box-shadow: 0 1px 4px rgba(0,0,0,.1);
            text-align: center;
        }

        .avatar {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            background: #2E7D32;
            color: #fff;
            font-size: 28px;
            line-height: 72px;
            margin: 0 auto 18px;
            font-weight: bold;
        }

        h2 {
            color: #2E7D32;
            margin-bottom: 24px;
            font-size: 20px;
        }

        .info { text-align: left; }
        .info p {
            padding: 11px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            color: #333;
            display: flex;
            align-items: center;
        }
        .info p:last-child { border-bottom: none; }
        .info strong {
            display: inline-block;
            width: 140px;
            color: #777;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .badge {
            padding: 3px 12px;
            border-radius: 20px;
            background: #e0e0e0;
            font-size: 12px;
            font-weight: bold;
            color: #444;
        }
        .badge-admin { background: #1F4E79; color: #fff; }
    </style>
</head>
<body>
    <nav>
        <span>👤 Portal Usuario</span>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit">Cerrar Sesión</button>
        </form>
    </nav>

    <div class="container">
        <div class="avatar">
            {{ strtoupper(substr($usuario->name, 0, 1)) }}
        </div>
        <h2>Mi Perfil</h2>

        <div style="margin-bottom:20px; padding:9px 16px; background:#f1f8f1; border-radius:6px; color:#2E7D32; font-size:13px; font-weight:bold; letter-spacing:.3px; border:1px solid #c8e6c9;">
            Creado por: Andrei Gabriel Rada Brun
        </div>

        <div class="info">
            <p>
                <strong>Nombre</strong>
                {{ $usuario->name }}
            </p>
            <p>
                <strong>Usuario</strong>
                {{ $usuario->username }}
            </p>
            <p>
                <strong>Email</strong>
                {{ $usuario->email }}
            </p>
            <p>
                <strong>Rol</strong>
                <span class="badge badge-{{ $usuario->role }}">
                    {{ $usuario->role === 'admin' ? 'Administrador' : 'Usuario' }}
                </span>
            </p>
            <p>
                <strong>Registrado</strong>
                {{ $usuario->created_at->format('d/m/Y') }}
            </p>
        </div>
    </div>
</body>
</html>
