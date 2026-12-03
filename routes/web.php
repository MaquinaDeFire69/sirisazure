<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware("guest")->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::middleware("auth")->group(function () {

    //INICIO RUTA HOME O BIENVENIDA AL SISTEMA SIRIS Y RETORNO POR DENEGACIÓN DE ACCESO POR ERROR 403 ACCESO NO AUTORIZADO
    Route::get('/home', [App\Http\Controllers\InicioController::class, 'index'])->name('home');
    /// FIN RUTA HOME O BIENVENIDA AL SISTEMA SIRIS Y RETORNO POR DENEGACIÓN DE ACCESO POR ERROR 403 ACCESO NO AUTORIZADO

    ///INICIO MI CUENTA - PARA TODOS LOS AMBITOS (ADMINISTRADOR Y ENLACE)
    //Inicio ruta - Mi cuenta
    Route::middleware("verificaAccesoRuta:gestionar.password.usuario,1")->group(function () {
        Route::get('/micuenta/cambiarpassword', [App\Http\Controllers\MiCuenta\CambiarContrasenaController::class, 'index'])->name('admin.cambiarcontra');
        Route::put('/micuenta/cambiarpassword', [App\Http\Controllers\MiCuenta\CambiarContrasenaController::class, 'cambiarPassword'])->name('actualizarpassworduser');
    });
    //Fin ruta - Mi cuenta
    ///FIN MI CUENTA - PARA TODOS LOS AMBITOS (ADMINISTRADOR Y ENLACE)

    /**************************************************************************/
    /***********************INICIO RUTAS ADMINISTRADOR*************************/
    /**************************************************************************/

    ///INICIO PANEL INFORMATIVO - ADMINISTRADOR
    //Inicio ruta - Panel Informativo
    Route::middleware(["verificaAccesoRuta:ver.panel.informativo.administrador,1", "verificaAccesoAdmin"])->group(function () {
        Route::get('/admin/panel', [App\Http\Controllers\Admin\PanelInformativo\PanelInformativoController::class, 'index'])->name('panel-informativo');
        Route::resource('/admin/panel', App\Http\Controllers\Admin\PanelInformativo\PanelInformativoController::class)->except(['index'])->names('panel-informativo');
    });
    //Fin ruta - Panel Informativo
    ///INICIO PANEL INFORMATIVO -ADMIMISTRADOR

    ///INICIO INFORME QUINCENAL - ADMINISTRADOR
    //Inicio ruta - Periodo informado
    Route::middleware("verificaAccesoRuta:ver.periodo.informado.administrador,2")->group(function () {
        Route::get('/admin/informeQuincenal/periodoInformado', [App\Http\Controllers\Admin\InformeQuincenal\PeriodoInformadoController::class, 'index'])->name('periodo-informado')->middleware('verificaAccesoAdmin');
    });
    //fin ruta - Periodo informado

    //Inicio ruta - Entes público
    Route::middleware("verificaAccesoRuta:ver.entes.publicos.administrador,2")->group(function () {
        Route::get('/admin/informeQuincenal/informeente', [App\Http\Controllers\Admin\InformeQuincenal\InformeEnteController::class, 'index'])->name('informe-ente')->middleware('verificaAccesoAdmin');
    });
    //fin ruta - Entes público
    ///FIN RUTAS INFORME QUINCENAL - ADMINISTRADOR

    ///INICIO SANCIONADOS - ADMINISTRADOR
    //Inicio ruta - Reportes
    Route::middleware("verificaAccesoRuta:ver.reportes.sancionados.administrador,2")->group(function () {
        
        Route::get('/admin/sancionados/reportes', [App\Http\Controllers\Admin\Sancionados\ReportesController::class, 'index'])
            ->name('listadosancionados')
            ->middleware('verificaAccesoAdmin');
            
        // MODIFICADA: Se agregó {tipo} para saber en qué modelo de base de datos buscar (Física, Moral o Servidor)
        Route::get('/admin/sancionados/expediente/{tipo}/{id}', [App\Http\Controllers\Admin\Sancionados\ExpedienteSancionadosController::class, 'mostrar'])
            ->name('expedientesancionado')
            ->middleware('verificaAccesoAdmin');

        // NUEVA: Ruta dedicada para la generación y descarga del PDF
        Route::get('/admin/sancionados/expediente/pdf/{tipo}/{id}', [App\Http\Controllers\Admin\Sancionados\ExpedienteSancionadosController::class, 'exportarPdf'])
            ->name('expedientesancionado.pdf')
            ->middleware('verificaAccesoAdmin');
            
    });
    //fin ruta - Reportes
    ///FIN RUTAS SANCIONADOS - ADMINISTRADOR

    ///INICIO RUTAS CONFIGURACIÓN - ADMINISTRADOR
    //Inicio ruta - Periodo informe
    Route::middleware("verificaAccesoRuta:gestionar.periodos.informes.administrador,2")->group(function () {
        Route::get('/admin/configuracion/periodoinforme', [App\Http\Controllers\Admin\Configuracion\PeriodoInformeController::class, 'index'])->name('configuracion.periodo-informe')->middleware('verificaAccesoAdmin');
        Route::get('/admin/configuracion/periodoinformes/editar/{id}', [App\Http\Controllers\Admin\Configuracion\PeriodoInformeController::class, 'edit'])->name('editarperiodoinforme')->middleware('verificaAccesoAdmin');
        Route::put('/admin/configuracion/periodoinformes/editar/{id}', [App\Http\Controllers\Admin\Configuracion\PeriodoInformeController::class, 'update'])->name('actualizarperiodoinforme')->middleware('verificaAccesoAdmin');
    });
    //Fin ruta - Periodo informe

    //Inicio ruta - Plazos informes
    Route::middleware("verificaAccesoRuta:gestionar.plazos.informes.administrador,2")->group(function () {
        Route::get('/admin/configuracion/plazosinformes', [App\Http\Controllers\Admin\Configuracion\PlazoInformeController::class, 'index'])->name('configuracion.plazo-informe')->middleware('verificaAccesoAdmin');
        Route::get('/admin/configuracion/plazosinformes/nuevo/', [App\Http\Controllers\Admin\Configuracion\PlazoInformeController::class, 'create'])->name('nuevoplazoinforme')->middleware('verificaAccesoAdmin');
        Route::post('/admin/configuracion/plazosinformes/registrar/', [App\Http\Controllers\Admin\Configuracion\PlazoInformeController::class, 'store'])->name('registrarplazoinforme')->middleware('verificaAccesoAdmin');
        Route::get('/admin/configuracion/plazosinformes/editar/{id}', [App\Http\Controllers\Admin\Configuracion\PlazoInformeController::class, 'edit'])->name('editarplazoinforme')->middleware('verificaAccesoAdmin');
        Route::put('/admin/configuracion/plazosinformes/editar/{id}', [App\Http\Controllers\Admin\Configuracion\PlazoInformeController::class, 'update'])->name('actualizarplazoinforme')->middleware('verificaAccesoAdmin');
    });
    //Fin ruta - Plazos informes

    //Inicio ruta - Entes públicos MODFICADO BY HANUAR VELAZQUEZ
    Route::middleware("verificaAccesoRuta:gestionar.entes.publicos.administrador,2")->group(function () {
        // INDEX (pantalla principal)
        Route::get('/admin/configuracion/entespublicos', [App\Http\Controllers\Admin\Configuracion\EntesPublicosController::class,'index'])->name('configuracion.entes-publicos')->middleware('verificaAccesoAdmin');
        // IMPORTAR
        Route::get('/admin/configuracion/entespublicos/importar', [App\Http\Controllers\Admin\Configuracion\EntesPublicosController::class,'importar'])->name('configuracion.entes-publicos.importar')->middleware('verificaAccesoAdmin');
        // SINCRONIZAR
        Route::post('/admin/configuracion/entespublicos/sincronizar', [App\Http\Controllers\Admin\Configuracion\EntesPublicosController::class,'sincronizarEntes'])->name('configuracion.entes-publicos.sincronizar')->middleware('verificaAccesoAdmin');
    });
    //Fin ruta - Entes públicos

    //Inicio rutas - usuarios enlaces
    Route::middleware("verificaAccesoRuta:gestionar.usuarios.enlaces.administrador,2")->group(function () {
        Route::get('/admin/configuracion/usuarios/listado/', [App\Http\Controllers\Admin\Configuracion\UsuariosEnlacesController::class, 'index'])->name('listadousersenlaces')->middleware('verificaAccesoAdmin');
        Route::get('/admin/configuracion/usuario/importar/', [App\Http\Controllers\Admin\Configuracion\UsuariosEnlacesController::class, 'importarusersAPIs3'])->name('importaruserenlace')->middleware('verificaAccesoAdmin');
        Route::get('/admin/configuracion/usuario/validar/', [App\Http\Controllers\Admin\Configuracion\UsuariosEnlacesController::class, 'validarusersAPIs3'])->name('validaruserenlace')->middleware('verificaAccesoAdmin');
        Route::get('/admin/configuracion/usuario/editar/{id}', [App\Http\Controllers\Admin\Configuracion\UsuariosEnlacesController::class, 'edit'])->name('editaruserenlace')->middleware('verificaAccesoAdmin');
        Route::put('/admin/configuracion/usuario/editar/{id}', [App\Http\Controllers\Admin\Configuracion\UsuariosEnlacesController::class, 'update'])->name('actualizaruserenlace')->middleware('verificaAccesoAdmin');
        Route::delete('/admin/configuracion/usuario/delete/{id}', [App\Http\Controllers\Admin\Configuracion\UsuariosEnlacesController::class, 'destroy'])->name('eliminaruserenlace')->middleware('verificaAccesoAdmin');
        Route::get('/admin/configuracion/usuario/vermodulos/{id}', [App\Http\Controllers\Admin\Configuracion\UsuariosEnlacesController::class, 'vistaregistramodulos'])->name('mostrarmodulosenlace')->middleware('verificaAccesoAdmin');
        Route::post('/admin/configuracion/usuario/accionmodulos/{id}', [App\Http\Controllers\Admin\Configuracion\UsuariosEnlacesController::class, 'accionregistramodulos'])->name('registrarmodulosenlace')->middleware('verificaAccesoAdmin');
    });
    //Fin rutas - usuarios enlaces
    ///FIN RUTAS CONFIGURACIÓN - ADMINISTRADOR

    /// INICIO RUTAS ADMINISTRACIÓN - ADMINISTRADOR
    //Inicio rutas - usuarios sistemas
    Route::middleware("verificaAccesoRuta:gestionar.usuarios.sistema.administrador,2")->group(function () {
        Route::get('/admin/administracion/usuarios/listado/', [App\Http\Controllers\Admin\Administracion\UsuariosSistemaController::class, 'index'])->name('listadousuarios')->middleware('verificaAccesoAdmin');
        Route::get('/admin/administracion/usuario/nuevo/', [App\Http\Controllers\Admin\Administracion\UsuariosSistemaController::class, 'create'])->name('nuevousuario')->middleware('verificaAccesoAdmin');
        Route::post('/admin/administracion/usuario/registrar/', [App\Http\Controllers\Admin\Administracion\UsuariosSistemaController::class, 'store'])->name('registrarusuario')->middleware('verificaAccesoAdmin');
        Route::get('/admin/administracion/usuario/editar/{id}', [App\Http\Controllers\Admin\Administracion\UsuariosSistemaController::class, 'edit'])->name('editarusuario')->middleware('verificaAccesoAdmin');
        Route::put('/admin/administracion/usuario/editar/{id}', [App\Http\Controllers\Admin\Administracion\UsuariosSistemaController::class, 'update'])->name('actualizarusuario')->middleware('verificaAccesoAdmin');
        Route::delete('/admin/administracion/usuario/delete/{id}', [App\Http\Controllers\Admin\Administracion\UsuariosSistemaController::class, 'destroy'])->name('eliminarusuario')->middleware('verificaAccesoAdmin');
        Route::get('/admin/administracion/usuario/vermodulos/{id}', [App\Http\Controllers\Admin\Administracion\UsuariosSistemaController::class, 'vistaregistramodulos'])->name('mostrarmodulos')->middleware('verificaAccesoAdmin');
        Route::post('/admin/administracion/usuario/accionmodulos/{id}', [App\Http\Controllers\Admin\Administracion\UsuariosSistemaController::class, 'accionregistramodulos'])->name('registrarmodulos')->middleware('verificaAccesoAdmin');
    });
    //Fin rutas - usuarios sistemas

    //Inicio - Menú sistema
    Route::middleware("verificaAccesoRuta:gestionar.menu.sistema.administrador,2")->group(function () {
        //Inicio rutas - modulos
        Route::get('/admin/administracion/modulos/listado/', [App\Http\Controllers\Admin\Administracion\MenuSistemaModulosController::class, 'index'])->name('listadomodulos')->middleware('verificaAccesoAdmin');
        Route::get('/admin/administracion/modulo/nuevo/', [App\Http\Controllers\Admin\Administracion\MenuSistemaModulosController::class, 'create'])->name('nuevomodulo')->middleware('verificaAccesoAdmin');
        Route::post('/admin/administracion/modulo/registrar/', [App\Http\Controllers\Admin\Administracion\MenuSistemaModulosController::class, 'store'])->name('registrarmodulo')->middleware('verificaAccesoAdmin');
        Route::get('/admin/administracion/modulo/editar/{id}', [App\Http\Controllers\Admin\Administracion\MenuSistemaModulosController::class, 'edit'])->name('editarmodulo')->middleware('verificaAccesoAdmin');
        Route::put('/admin/administracion/modulo/editar/{id}', [App\Http\Controllers\Admin\Administracion\MenuSistemaModulosController::class, 'update'])->name('actualizarmodulo')->middleware('verificaAccesoAdmin');
        Route::delete('/admin/administracion/modulo/delete/{id}', [App\Http\Controllers\Admin\Administracion\MenuSistemaModulosController::class, 'destroy'])->name('eliminarmodulo')->middleware('verificaAccesoAdmin');
        //Fin rutas - modulos

        //Inicio rutas - opciones
        Route::get('/admin/administracion/opciones/listado/{id}', [App\Http\Controllers\Admin\Administracion\MenuSistemaOpcionesController::class, 'index'])->name('listadoopciones')->middleware('verificaAccesoAdmin');
        Route::get('/admin/administracion/opcion/nuevo/{id}', [App\Http\Controllers\Admin\Administracion\MenuSistemaOpcionesController::class, 'create'])->name('nuevaopcion')->middleware('verificaAccesoAdmin');
        Route::post('/admin/administracion/opcion/registrar/{id}', [App\Http\Controllers\Admin\Administracion\MenuSistemaOpcionesController::class, 'store'])->name('registraropcion')->middleware('verificaAccesoAdmin');
        Route::get('/admin/administracion/opcion/editar/{id}', [App\Http\Controllers\Admin\Administracion\MenuSistemaOpcionesController::class, 'edit'])->name('editaropcion')->middleware('verificaAccesoAdmin');
        Route::put('/admin/administracion/opcion/editar/{id}', [App\Http\Controllers\Admin\Administracion\MenuSistemaOpcionesController::class, 'update'])->name('actualizaropcion')->middleware('verificaAccesoAdmin');
        Route::delete('/admin/administracion/opcion/delete/{id}', [App\Http\Controllers\Admin\Administracion\MenuSistemaOpcionesController::class, 'destroy'])->name('eliminaropcion')->middleware('verificaAccesoAdmin');
        //Fin rutas - opciones
    });
    //Fin - Menú sistema
    /// FIN RUTAS ADMINISTRACIÓN - ADMINISTRADOR

    /**************************************************************************/
    /***********************FIN RUTAS ADMINISTRADOR****************************/
    /**************************************************************************/


    /**************************************************************************/
    /***********************INICIO RUTAS ENLACE********************************/
    /**************************************************************************/

    ///INICIO PANEL INFORMATIVO - ENLACE
    //Inicio ruta - Panel Informativo
    Route::middleware("verificaAccesoRuta:ver.panel.informativo.enlace,1")->group(function () {
        Route::get('/enlace/panel', [App\Http\Controllers\Enlace\PanelInformativo\PanelInformativoEnlaceController::class, 'index'])->name('enlace.panel-informativo')->middleware('verificaAccesoEnlace');
    });
    //Fin ruta - Panel Informativo
    ///FIN PANEL INFORMATIVO - ENLACE

    ///INICIO INFORME QUINCENAL - ENLACE
    //Inicio ruta - Informe quincenal
    Route::middleware("verificaAccesoRuta:generar.informe.quincenal.enlace,1")->group(function () {
        Route::get('/enlace/informeQuincenal/', [App\Http\Controllers\Enlace\InformeQuincenal\InformeQuincenalController::class, 'index'])->name('enlace.informe_quincenal')->middleware('verificaAccesoEnlace');
        
        // Ruta para procesar y guardar el envío del informe
        //Route::post('/enlace/informeQuincenal/guardar', [App\Http\Controllers\Enlace\InformeQuincenal\InformeQuincenalController::class, 'guardarInforme'])->name('enlace.informeQuincenal.guardar')->middleware('verificaAccesoEnlace');

        Route::post('/enlace/informeQuincenal/enviar', [App\Http\Controllers\Enlace\InformeQuincenal\InformeQuincenalController::class, 'enviar'])
            ->name('enlace.informe_quincenal.enviar')
            ->middleware('verificaAccesoEnlace');        
    });
    //fin ruta - Informe quincenal
    ///FIN RUTAS INFORME QUINCENAL - ENLACE

    ///INICIO CONSULTAR INFORMES - ENLACE
    //Inicio ruta - Consultar Informes
    Route::middleware("verificaAccesoRuta:ver.informes.enlace,1")->group(function () {
        Route::get('/enlace/consultaInformes', [App\Http\Controllers\Enlace\ConsultarInformes\ConsultarInformesController::class, 'index'])->name('enlace.consultar_informe')->middleware('verificaAccesoEnlace');
    });
    //Fin ruta - Consultar Informes
    ///FIN CONSULTAR INFORMES -ENLACE

   //Inicio ruta - Reportes
   ///INICIO SANCIONADOS - ENLACE
    Route::middleware("verificaAccesoRuta:ver.reportes.sancionados.enlace,2")->group(function () {
        Route::get('/enlace/sancionados/reportes', [App\Http\Controllers\Enlace\Sancionados\SancionadosReporteController::class, 'index'])->name('enlace.listadosancionados')->middleware('verificaAccesoEnlace');
        
        // Detalle (Show)
        Route::get('/enlace/sancionados/show/{tipo}/{id}', [App\Http\Controllers\Enlace\Sancionados\SancionadosReporteController::class, 'show'])->name('sancionados.show')->middleware('verificaAccesoEnlace');

        // PDF (Apuntando a exportarPdf)
        Route::get('/enlace/sancionados/pdf/{tipo}/{id}', [App\Http\Controllers\Enlace\Sancionados\SancionadosReporteController::class, 'exportarPdf'])->name('sancionados.pdf')->middleware('verificaAccesoEnlace');

        Route::get('/enlace/sancionados/acuse/pdf/{id}', [App\Http\Controllers\Enlace\Sancionados\SancionadosReporteController::class, 'exportarAcusePdf'])
            ->name('sancionados.acuse.pdf')
            ->middleware('verificaAccesoEnlace');        
    });
    ///FIN RUTAS SANCIONADOS - ENLACE


    /**************************************************************************/
    /***********************FIN RUTAS ENLACE***********************************/
    /**************************************************************************/

     //INICIO RUTA LOGOUT O CIERRE DE SESIÓN PARA SALIR DEL SISTEMA SIRIS
    //Inicio ruta logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    //Fin ruta logout
    //FIN RUTA LOGOUT O CIERRE DE SESIÓN PARA SALIR DEL SISTEMA SIRIS
});