<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Inventario | Demo</title>
    <!-- AdminLTE CSS  -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    
    <style>
        .filtros-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: flex-end;
        }
        .filtro-item {
            flex: 1;
            min-width: 200px;
        }
        .filtro-acciones {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        @media (max-width: 768px) {
            .filtro-acciones {
                width: 100%;
                justify-content: space-between;
                margin-top: 10px;
            }
            .filtro-acciones button {
                flex: 1;
            }
        }
    </style>
</head>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <!-- Navbar básico -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="#" class="nav-link">Inicio</a>
            </li>
        </ul>
    </nav>

    <!-- Sidebar básico -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link">
            <span class="brand-text font-weight-light">Módulo Inventario</span>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item">
                        <a href="#" class="nav-link active">
                            <i class="nav-icon fas fa-boxes"></i>
                            <p>Escaneos Recientes</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Contenido Principal -->
    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Registros de Inventario (Sincronizados)</h1>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <!-- Tarjeta de Filtros -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title"><i class="fas fa-filter"></i> Filtros de Búsqueda</h3>
                    </div>
                    <div class="card-body">
                        <form id="formFiltros" action="{{ url('/panel-inventario') }}" method="GET">
                            <div class="filtros-container">
                                
                                <div class="filtro-item">
                                    <label class="text-muted text-sm">SELECCIONAR LOCAL</label>
                                    <select name="local" class="form-control">
                                        <option value="">Seleccione...</option>
                                        <option value="Mulchen" {{ request('local') == 'Mulchen' ? 'selected' : '' }}>Mulchen</option>
                                    </select>
                                </div>

                                <div class="filtro-item">
                                    <label class="text-muted text-sm">INVENTARIO ACTIVO</label>
                                    <select name="inventario_activo" class="form-control bg-light text-success font-weight-bold border-success">
                                        <option value="1"><i class="fas fa-check-circle"></i> ID: 1 - Inventario de Julio 2026 - Mulchen</option>
                                    </select>
                                </div>

                                <div class="filtro-item">
                                    <label class="text-muted text-sm">METRO / PASILLO</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                        </div>
                                        <input type="text" name="metro" class="form-control" placeholder="1000" value="{{ request('metro') }}">
                                        <div class="input-group-append">
                                            <button class="btn btn-outline-secondary" type="button">Todo</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="filtro-acciones">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Listar</button>
                                    <!-- BOTONES DE EXPORTACION -->
                                    <a href="{{ route('inventario.exportar.pdf', request()->query()) }}" class="btn btn-danger">
                                        <i class="fas fa-file-pdf"></i> Exportar PDF
                                    </a>
                                    <a href="{{ url('/panel-inventario/exportar/excel') }}?{{ http_build_query(request()->all()) }}" class="btn btn-success">
                                        <i class="fas fa-file-excel"></i> Exportar a EXCEL
                                    </a>

                                </div>

                            </div>
                        </form>
                    </div>
                </div>
                <div class="card card-primary card-outline">
                    <div class="card-body p-0 table-responsive">
                        <table class="table table-striped table-hover text-nowrap" id="tablaInventario">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>SKU</th>
                                    <th>Cantidad</th>
                                    <th>Metro</th>
                                    <th>Hora de Escaneo</th>
                                    <th>Sincronizado en</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Directiva de Blade para iterar sobre los datos -->
                                @foreach ($escaneos as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td><strong>{{ $item->sku }}</strong></td>
                                        <td><span class="badge bg-success">{{ $item->cantidad }}</span></td>
                                        <td>{{ $item->metro }}</td>
                                        <td>{{ $item->fecha }}</td>
                                        <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    </div>

</div>

<!-- Scripts básicos -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- Scripts de DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tablaInventario').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json"
            },
            "paging": true,
            "lengthChange": false,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true
        });
    });
</script>
</body>
</html>