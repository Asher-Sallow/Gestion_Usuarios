<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Admin — Gestión de Usuarios</title>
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
        nav span { font-size: 16px; font-weight: bold; }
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

        .container { max-width: 920px; margin: 30px auto; padding: 0 16px; }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }
        h2 { color: #1F4E79; font-size: 20px; }

        .btn-crear {
            background: #1F4E79;
            color: #fff;
            padding: 9px 18px;
            border-radius: 4px;
            text-decoration: none;
            font-size: 14px;
        }
        .btn-crear:hover { background: #163A5F; }

        .alert {
            background: #d4edda;
            color: #155724;
            padding: 10px 14px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
        }

        table {
            width: 100%;
            background: #fff;
            border-collapse: collapse;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 1px 4px rgba(0,0,0,.1);
        }
        th {
            background: #1F4E79;
            color: #fff;
            padding: 12px 14px;
            text-align: left;
            font-size: 13px;
        }
        td {
            padding: 11px 14px;
            font-size: 14px;
            border-bottom: 1px solid #eee;
            color: #333;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f7f9fc; }

        .badge {
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge-admin { background: #1F4E79; color: #fff; }
        .badge-user  { background: #e0e0e0; color: #444; }

        .btn-edit {
            color: #1F4E79;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            margin-right: 10px;
        }
        .btn-del {
            color: #c00;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            padding: 0;
        }
        .btn-del:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <nav>
        <span>⚙️ Panel Administrador</span>
        <form method="POST" action="/logout">
            @csrf
            <button type="submit">Cerrar Sesión</button>
        </form>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert">✔ {{ session('success') }}</div>
        @endif

        <div class="header">
            <h2>Gestión de Usuarios</h2>
            <a href="/admin/usuarios/crear" class="btn-crear">+ Nuevo Usuario</a>
        </div>

        <div style="text-align:center; margin-bottom:18px; padding:10px; background:#fff; border-radius:6px; box-shadow:0 1px 4px rgba(0,0,0,.1); color:#1F4E79; font-size:13px; font-weight:bold; letter-spacing:.3px;">
            Creado por: Andrei Gabriel Rada Brun
        </div>

        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Registrado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuarios as $u)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->username }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        <span class="badge badge-{{ $u->role }}">
                            {{ $u->role === 'admin' ? 'Admin' : 'Usuario' }}
                        </span>
                    </td>
                    <td>{{ $u->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="/admin/usuarios/{{ $u->id }}/editar" class="btn-edit">Editar</a>
                        <form method="POST" action="/admin/usuarios/{{ $u->id }}" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-del"
                                onclick="return confirm('¿Eliminar a {{ $u->name }}?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
