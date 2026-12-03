@extends('layouts.master')

@section('content')

    <div class="page-title p-4">

        <div class="row">
            <div class="col-12 col-md-8 order-md-1 order-last">
                <h3>Configuración</h3>
                <p class="text-subtitle text-muted">
                    El presente apartado visualiza la información de los entes públicos disponibles
                </p>
            </div>

            <div class="col-12 col-md-4 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item active">Entes públicos</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="page-content p-4">

            <section class="section">
                <div class="card">

                    <!-- HEADER -->
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="card-title">Listado de entes públicos</h5>
                            </div>

                            <div class="col-md-6 text-end">
                                <button id="btnImportar" class="btn btn-success btn-sm">
                                    <i class="bi bi-database-add"></i> Importar
                                </button>

                                <button id="btnValidar" class="btn btn-warning btn-sm" disabled>
                                    <i class="bi bi-check2-square"></i> Sincronizar
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- BODY -->
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="table1">

                                <thead class="bg-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Ente público</th>
                                    <th>Estatus</th>
                                </tr>
                                </thead>

                                <tbody>
                                @forelse($entes as $index => $ente)
                                    <tr>
                                        <td class="text-center">
                                            {{ $index + 1 }}
                                        </td>

                                        <td>
                                            {{ $ente->nombre ?? 'N/A' }}
                                        </td>

                                        <td class="text-center">
                                            @if($ente->estatus == 1)
                                                <span class="badge bg-success">Activo</span>
                                            @else
                                                <span class="badge bg-danger">Inactivo</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- =========================
         LIBRERÍAS (IMPORTANTE)
    ========================= -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- =========================
         SCRIPT
    ========================= -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            console.log('Vista cargada');

            const btnImportar = document.getElementById('btnImportar');
            const btnSync = document.getElementById('btnValidar');

            // =========================
            // DATA TABLE (SEGURO)
            // =========================
            if (window.$ && $.fn.DataTable) {

                if ($.fn.DataTable.isDataTable('#table1')) {
                    $('#table1').DataTable().destroy();
                }

                $('#table1').DataTable({
                    responsive: true,
                    pageLength: 10,
                    language: {
                        emptyTable: "No hay registros disponibles"
                    }
                });

            } else {
                console.warn('DataTables no cargado');
            }

            // =========================
            // ALERTA INICIAL
            // =========================
            if (!sessionStorage.getItem('alertaImportacionMostrada')) {
                Swal.fire({
                    icon: 'info',
                    title: 'Recomendación',
                    text: 'Se recomienda realizar una importación de datos antes de continuar.',
                    confirmButtonText: 'Entendido'
                });

                sessionStorage.setItem('alertaImportacionMostrada', 'true');
            }

            // =========================
            // IMPORTAR
            // =========================
            btnImportar.addEventListener('click', function () {

                console.log('CLICK IMPORTAR');

                Swal.fire({
                    title: 'Consultando API...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                fetch("{{ url('admin/configuracion/entespublicos/importar') }}")
                    .then(res => {
                        console.log('STATUS:', res.status);
                        return res.json();
                    })
                    .then(data => {

                        console.log('RESPONSE:', data);

                        if (!data.ok) {
                            btnSync.disabled = true;

                            Swal.fire({
                                icon: 'error',
                                title: 'API no disponible',
                                text: data.mensaje
                            });

                            return;
                        }

                        btnSync.disabled = false;

                        Swal.fire({
                            icon: 'success',
                            title: 'Datos cargados',
                            text: `Total: ${data.total}`
                        });

                    })
                    .catch(err => {

                        console.error(err);

                        btnSync.disabled = true;

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error de conexión'
                        });

                    });

            });

            // =========================
            // SINCRONIZAR
            // =========================
            btnSync.addEventListener('click', function () {

                Swal.fire({
                    title: 'Sincronizando...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                fetch("{{ url('admin/configuracion/entespublicos/sincronizar') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    }
                })
                    .then(res => res.json())
                    .then(data => {

                        if (!data.ok) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.mensaje
                            });
                            return;
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Sincronización completada',
                            text: data.mensaje
                        }).then(() => location.reload());

                    })
                    .catch(() => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error de conexión'
                        });
                    });

            });

        });
    </script>

@endsection
