<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistema Inventario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background-color: #F0ECDD;
        }

        .sidebar{
            width: 250px;
            min-height: 100vh;
            background: #02122F;
        }

        .sidebar a{
            color: white;
            text-decoration: none;
            display: block;
            padding: 15px;
            transition: 0.3s;
        }

        .sidebar a:hover{
            background: #23354D;
            padding-left: 20px;
        }

        .content{
            flex: 1;
            padding: 25px;
        }

        .card{
            border: none;
            border-radius: 15px;
        }

        .table{
            border-radius: 10px;
            overflow: hidden;
        }

        .table-dark{
            background-color: #23354D !important;
        }

        .btn-primary{
            background-color: #495B7D;
            border: none;
        }

        .btn-primary:hover{
            background-color: #23354D;
        }

        .btn-warning{
            color: white;
        }

    </style>

</head>

<body>

<div class="d-flex">

    <div class="sidebar">

        <h3 class="text-white text-center py-4">
            Inventario
        </h3>

        <a href="{{ route('equipos.index') }}">
            <i class="bi bi-pc-display"></i>
            Equipos
        </a>

        <a href="{{ route('ubicaciones.index') }}">
            <i class="bi bi-building"></i>
            Ubicaciones
        </a>

        <a href="{{ route('mantenimientos.index') }}">
            <i class="bi bi-tools"></i>
            Mantenimientos
        </a>

    </div>

    <div class="content">

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

        @endif

        @if(session('error'))

            <div class="alert alert-danger alert-dismissible fade show">

                {{ session('error') }}

                <button class="btn-close"
                        data-bs-dismiss="alert">
                </button>

            </div>

        @endif

        @yield('contenido')

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>