<?php
session_start();
if (!isset($_SESSION['nombre'])) {
    header('Location: login.html');
    exit();
}
$nombre = $_SESSION['nombre'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIPARTS</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
            <!-- HOJAS DE ESTILO --> 
    <link rel="stylesheet" href="style/css/Computo.css">
    <link rel="stylesheet" href="style/css/tabla.css">
    <link rel="stylesheet" href="style/css/nav.css">

    <!-- COMUNICACION ENTRE EL FRONT END Y BACKEND -->
    <script src="Js/invEquiposCompu/insertar.js">  </script>
    <script src="Js/invEquiposCompu/eliminar.js">  </script>
    <script src="Js/invEquiposCompu/editar.js"> </script>
    <script src="Js/invEquiposCompu/GenerarExcel.js"> </script>
    <script src="Js/invEquiposCompu/busqueda.js"></script>

</head>

<body>
    <div class="sidebar">
        <h2>UNIPARTS</h2>
        <!-- LISTA DEL MANU DE DIRECCIONES --> 
        <ul>
            <li><a href="Directorio.php">Directorio</a></li>
            <li><a href="InvEquipoCompu.php">Inv. Equipos Computo</a></li>
            <li><a href="InvCelulares.php">Inv. Celulares</a></li>
            <li><a href="InvImpresoras.php">Inv. Impresoras</a></li>
            <li><a href="InvNoBreaks.php">Inv. NoBreak´s</a></li>
            <li><a href="MantenimientoPreventivo.php">Mantenimientos Prev</a></li>
            <li><a href="Compras.php">Compras</a></li>
            <li><a href="historial.php">Historial</a></li>
            <li><a href="Usuarios.php">Usuarios</a></li>
        </ul>

    </div>
    <div class="container-fluid">
        <h1>Sistema Integral Multi-Inventario.</h1>
        <p>Inventario del personal del equipo de computo de la empresa UNIPARTS S.A de C.V</p>

        <!-- ESTA ETIQUETA TIENE UNA IMAGEN PARA CERRAR SECCION DE USUARIO --> 
        <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>

        <div class="select-container">
            <label>Tabla de los equipos de computo:</label><br>
            Busqueda Por:
        <!-- BOTON PARA SELECCIONAR EL FILTRO, RECOMIENDO NO MOVERLE MUCHO --> 
            <select id="filterType">
                <option value="nom_responsable">Nombre del Responsable</option>
                <option value="nom_equipo">Nombre del Equipo</option>
                <option value="id">ID</option>
                <option value="ubicacion">Ubicación</option>
                <option value="area">Área</option>
                <option value="marca">Marca</option>
                <option value="tipo">Tipo</option>
                <option value="modelo_cpu">Modelo del CPU</option>
                <option value="num_serie_cpu">#NSerie </option>
                <option value="modelo_monitor">Modelo del Monitor</option>
                <option value="fecha_asegurado">Fecha de Aseguramiento</option>
                <option value="SisOpe">Sistema Operativo</option>
                <option value="ram">RAM</option>
                <option value="discduro">Disco Duro</option>
                <option value="procesador">Procesador</option>
                <option value="officeVersion">Paquetería Office</option>
                <option value="modeloNB">Modelo de NoBreak</option>
                <option value="numSerieNB">Número de Serie NoBreak</option>
            </select>

            <input placeholder="Buscar" type="search" id="filterValue">
            <button class="small-button" onclick="filterData()"><img src="img/lupa.png" width="17px" height="17px">Buscar</button>
            
            <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal"><img src="img/registro.png" width="17px" height="17px"> Nuevo Registro</button>
            <button type="button" class="btn btn-success btn-sm" onclick="window.location.href='IPS.php';">Direccion de IPS</button>
            <!-- ESTE BOTON TIENE UNA DIRECCION PARA MANDAR PETICION Y GENERAR EL ARCHIVO EXCEL --> 
            <a href='../src/backend/InvEquiposCompu/GenerarExcel.php' class='btn btn-light'><img src="img/sobresalir.png" width="27px" height="27px"></a>

        </div>
        <!-- Modal para Nuevo Registro -->
        <div class="modal fade" id="nuevoRegistroModal" tabindex="-1" aria-labelledby="nuevoRegistroModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="nuevoRegistroModalLabel">Nuevo Registro</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="nuevoRegistroForm">
                            <!-- Aquí puedes agregar tus campos del formulario -->
                            <div class="form-group">
                                <label for="id">ID</label>
                                <input type="number" placeholder="Escribe el ID del ultimo registro de la tabla"
                                    class="form-control" id="id" name="id" required>
                            </div>
                            <div class="form-group">
                                <label for="nombreEquipo">Nombre del Equipo</label>
                                <input type="text" placeholder="Escribe el nombre del equipo" class="form-control"
                                    id="nombreEquipo" name="nombreEquipo" required>
                            </div>
                            <div class="form-group">
                                <label for="responsable">Responsable del equipo</label>
                                <input type="text" placeholder="Escribe el nombre del responsable" class="form-control"
                                    id="responsable" name="responsable" required>
                            </div>
                            <div class="form-group">
                                <label for="enUso">¿Esta en uso el equipo?</label>
                                <select class="form-control" id="enUso" name="enUso" required>
                                    <option>Si</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="ubicacion">Ubicacion del equipo</label>
                                <select class="form-control" id="ubicacion" name="ubicacion" required>
                                    <option>CDMX,MATRIZ</option>
                                    <option>Guadalajara, Jalísco</option>
                                    <option>Mérida, Yucatán</option>
                                    <option>Monterrey, Nuevo León</option>
                                    <option>Querétaro, Querétaro.</option>
                                    <option>TIENDA, UNAM,CDMX</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="area">Area donde va estar el equipo</label>
                                <input type="text" placeholder="Escribe el area donde esta el equipo"
                                    class="form-control" id="area" name="area" required>
                            </div>
                            <div class="form-group">
                                <label for="marca">Marca del equipo</label>
                                <input type="text" placeholder="Escribe la marca del equipo" class="form-control"
                                    id="marca" name="marca" required>
                            </div>
                            <div class="form-group">
                                <label for="tipo">Tipo (Laptop o Escritorio)</label>
                                <select class="form-control" id="tipo" name="tipo" required>
                                    <option>Laptop</option>
                                    <option>Escritorio</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="modeCPU">Modelo CPU</label>
                                <input type="text" placeholder="Escribe el Modelo del CPU" class="form-control"
                                    id="modeCPU" name="modeCPU" required>
                            </div>
                            <div class="form-group">
                                <label for="serie">N° Serie del equipo</label>
                                <input type="text" placeholder="Escribe el numero de serie del equipo"
                                    class="form-control" id="serie" name="serie" required>
                            </div>
                            <div class="form-group">
                                <label for="modeloMonitor">Modelo Monitor</label>
                                <input type="text" placeholder="Escribe el Modelo del monitor" class="form-control"
                                    id="modeloMonitor" name="modeloMonitor" required>
                            </div>
                            <div class="form-group">
                                <label for="ip">IP</label>
                                <input type="text" placeholder="Escribe la Ip" class="form-control" id="ip" name="ip"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="tipoIP">Tipo IP (DHCP o Static)</label>
                                <select class="form-control" id="tipoIP" name="tipoIP" required>
                                    <option>DHCP</option>
                                    <option>Static</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="observaciones">Observaciones</label>
                                <input type="text" placeholder="Observaciones" class="form-control" id="observaciones"
                                    name="observaciones" required>
                            </div>
                            <div class="form-group">
                                <label for="restauracion">Restauraciones</label>
                                <input type="text" placeholder="Escribe la Restauracion" class="form-control"
                                    id="restauracion" name="restauracion" required>
                            </div>
                            <div class="form-group">
                                <label for="dominio">¿Tiene dominio?</label>
                                <select class="form-control" id="dominio" name="dominio" required>
                                    <option>Si</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="teclado">Teclado</label>
                                <input type="text" placeholder="Escribe el modelo del teclado" class="form-control"
                                    id="teclado" name="teclado" required>
                            </div>
                            <div class="form-group">
                                <label for="mouse">Mouse</label>
                                <input type="text" placeholder="Escribe el modelo del Mouse" class="form-control"
                                    id="mouse" name="mouse" required>
                            </div>
                            <div class="form-group">
                                <label for="asegurado">¿Esta asegurado el equipo?</label>
                                <select class="form-control" id="asegurado" name="asegurado" required>
                                    <option>Si</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="fecha_segurado">Fecha de Asegurado</label>
                                <input type="date" placeholder="Escribe la fecha de aseguramiento" class="form-control"
                                    id="fecha_segurado" name="fecha_segurado">
                            </div>
                            <div class="form-group">
                                <label for="monAsegura">Monto Asegurado</label>
                                <input type="text" placeholder="Escribe el monto asegurado" class="form-control"
                                    id="monAsegura" name="monAsegura" required>
                            </div>
                            <div class="form-group">
                                <label for="SistOperativo">Sistema Operativo</label>
                                <input type="text" placeholder="Escribe el Sistema Operativo" class="form-control"
                                    id="SistOperativo" name="SistOperativo" required>
                            </div>
                            <div class="form-group">
                                <label for="ram">Memoria RAM</label>
                                <input type="text" placeholder="Escribe el modelo de memoria RAM" class="form-control"
                                    id="ram" name="ram" required>
                            </div>
                            <div class="form-group">
                                <label for="disDuro">almacenamiento del Disco Duro</label>
                                <input type="text" placeholder="Escribe el almacenamiento del disco duro"
                                    class="form-control" id="disDuro" name="disDuro" required>
                            </div>
                            <div class="form-group">
                                <label for="procesador">Procesador</label>
                                <input type="text" placeholder="Escribe el procesador que tiene" class="form-control"
                                    id="procesador" name="procesador" required>
                            </div>
                            <div class="form-group">
                                <label for="seMonitor">N°Serie Monitor</label>
                                <input type="text" placeholder="Escribe el numero de serie del monitor"
                                    class="form-control" id="seMonitor" name="seMonitor" required>
                            </div>
                            <div class="form-group">
                                <label for="officeV">Version de Office</label>
                                <input type="text" placeholder="Escribe la version de office que tiene"
                                    class="form-control" id="officeV" name="officeV" required>
                            </div>
                            <div class="form-group">
                                <label for="camBateria">Cambio Bateria</label>
                                <input type="text" placeholder="Escribe el cambio de bateria en caso de tener"
                                    class="form-control" id="camBateria" name="camBateria" required>
                            </div>
                            <div class="form-group">
                                <label for="moNB">Modelo NB</label>
                                <input type="text" placeholder="Escribe el Modelo del NB" class="form-control" id="moNB"
                                    name="moNB" required>
                            </div>
                            <div class="form-group">
                                <label for="numSeNB">N° Serie NB</label>
                                <input type="text" placeholder="Escribe el numero de serie" class="form-control"
                                    id="numSeNB" name="numSeNB" required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="button" class="btn btn-primary" onclick="submitNuevoRegistro()">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- VENTANA MODAL EDITAR -->
        <div class="modal fade" id="editarRegistroModal" tabindex="-1" aria-labelledby="editarRegistroModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editarRegistroModalLabel">Editar Registro</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editarRegistroForm" action="backend/InvEquiposCompu/update_registro.php"
                            method="POST">
                            <!-- Aquí puedes agregar tus campos del formulario -->
                            <div class="form-group">
                                <label for="editarid">ID</label>
                                <input type="number" class="form-control" id="editarid" name="editarid" readonly>
                            </div>
                            <div class="form-group">
                                <label for="editarnombreEquipo">Nombre del Equipo</label>
                                <input type="text" class="form-control" id="editarnombreEquipo"
                                    name="editarnombreEquipo" required>
                            </div>
                            <div class="form-group">
                                <label for="editarresponsable">Responsable del equipo</label>
                                <input type="text" class="form-control" id="editarresponsable" name="editarresponsable"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="editarenUso">¿Esta en uso el equipo?</label>
                                <select class="form-control" id="editarenUso" name="editarenUso" id="editarenUso"
                                    required>
                                    <option>Si</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="editar_ubicacion">Ubicacion del equipo</label>
                                <select class="form-control" id="editar_ubicacion" name="editar_ubicacion" required>
                                    <option>CDMX,MATRIZ</option>
                                    <option>Guadalajara, Jalísco</option>
                                    <option>Mérida, Yucatán</option>
                                    <option>Monterrey, Nuevo León</option>
                                    <option>Querétaro, Querétaro.</option>
                                    <option>TIENDA, UNAM,CDMX</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="editar_area">Area</label>
                                <input type="text" class="form-control" id="editar_area" name="editar_area" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_marca">Marca del equipo</label>
                                <input type="text" class="form-control" id="editar_marca" name="editar_marca" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_tipo">Tipo (Laptop o escritorio)</label>
                                <input type="text" class="form-control" id="editar_tipo" name="editar_tipo" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_modeCPU">Modelo CPU</label>
                                <input type="text" class="form-control" id="editar_modeCPU" name="editar_modeCPU"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="editar_serie">N° Serie del equipo</label>
                                <input type="text" class="form-control" id="editar_serie" name="editar_serie" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_modeloMonitor">Modelo Monitor</label>
                                <input type="text" class="form-control" id="editar_modeloMonitor"
                                    name="editar_modeloMonitor" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_ip">IP</label>
                                <input type="text" class="form-control" id="editar_ip" name="editar_ip" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_tipoIP">Tipo IP (DHCP o Static)</label>
                                <input type="text" class="form-control" id="editar_tipoIP" name="editar_tipoIP"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="editar_observaciones">Observaciones</label>
                                <input type="text" class="form-control" id="editar_observaciones"
                                    name="editar_observaciones" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_restauracion">Restauracion</label>
                                <input type="text" class="form-control" id="editar_restauracion"
                                    name="editar_restauracion" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_dominio">¿Tiene dominio?</label>
                                <select class="form-control" id="editar_dominio" name="editar_dominio" required>
                                    <option>Si</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="editar_teclado">Teclado</label>
                                <input type="text" class="form-control" id="editar_teclado" name="editar_teclado"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="editar_mouse">Mouse</label>
                                <input type="text" class="form-control" id="editar_mouse" name="editar_mouse" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_asegurado">¿Esta asegurado el equipo?</label>
                                <select class="form-control" id="editar_asegurado" name="editar_asegurado" required>
                                    <option>Si</option>
                                    <option>No</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="editar_fecha_segurado">Fecha Asegurado</label>
                                <input type="date" class="form-control" id="editar_fecha_segurado"
                                    name="editar_fecha_segurado">
                            </div>
                            <div class="form-group">
                                <label for="editar_monAsegura">Monto Asegurado del equipo</label>
                                <input type="text" class="form-control" id="editar_monAsegura" name="editar_monAsegura"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="editar_SistOperativo">Sistema Operativo</label>
                                <input type="text" class="form-control" id="editar_SistOperativo"
                                    name="editar_SistOperativo" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_ram">Memoria RAM</label>
                                <input type="text" class="form-control" id="editar_ram" name="editar_ram" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_disDuro">Almacenamiento del Disco Duro</label>
                                <input type="text" class="form-control" id="editar_disDuro" name="editar_disDuro"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="editar_procesador">Procesador</label>
                                <input type="text" class="form-control" id="editar_procesador" name="editar_procesador"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="editar_seMonitor">N° Serie Monitor</label>
                                <input type="text" class="form-control" id="editar_seMonitor" name="editar_seMonitor"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="editar_officeV">version de Office</label>
                                <input type="text" class="form-control" id="editar_officeV" name="editar_officeV"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="editar_camBateria">Cambio Bateria</label>
                                <input type="text" class="form-control" id="editar_camBateria" name="editar_camBateria"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="editar_moNB">Modelo NB</label>
                                <input type="text" class="form-control" id="editar_moNB" name="editar_moNB" required>
                            </div>
                            <div class="form-group">
                                <label for="editar_numSeNB">N° Serie NB</label>
                                <input type="text" class="form-control" id="editar_numSeNB" name="editar_numSeNB"
                                    required>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary" form="editarRegistroForm">Guardar</button>
                    </div>
                </div>
            </div>
        </div>
        
<!-- TABLA Y SUS DIMENSIONES ES AQUI -->
        <div class="table-container table-responsive">
        <table class="styled-table table-hover table-sm  table-striped">

                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell">ID</th>
                        <th class="d-none d-sm-table-cell">Nombre del Equipo</th>
                        <th class="d-none d-sm-table-cell">Responsable</th>
                        <th class="d-none d-sm-table-cell">Uso</th>
                        <th class="d-none d-sm-table-cell">Ubicación</th>
                        <th class="d-none d-sm-table-cell">Área</th>
                        <th class="d-none d-sm-table-cell">Marca</th>
                        <th class="d-none d-sm-table-cell">Tipo</th>
                        <th class="d-none d-sm-table-cell">Modelo CPU</th>
                        <th class="d-none d-sm-table-cell">#Serie</th>
                        <th class="d-none d-sm-table-cell">Modelo Monitor</th>
                        <th class="d-none d-sm-table-cell">IP</th>
                        <th class="d-none d-sm-table-cell">Tipo IP</th>
                        <th class="d-none d-sm-table-cell">Observaciones</th>
                        <th class="d-none d-sm-table-cell">Restauración</th>
                        <th class="d-none d-sm-table-cell">Dominio</th>
                        <th class="d-none d-sm-table-cell">Teclado</th>
                        <th class="d-none d-sm-table-cell">Mouse</th>
                        <th class="d-none d-sm-table-cell">Asegurado</th>
                        <th class="d-none d-sm-table-cell">Fecha Asegurada</th>
                        <th class="d-none d-sm-table-cell">Monto Asegurado</th>
                        <th class="d-none d-sm-table-cell">Sistema Operativo</th>
                        <th class="d-none d-sm-table-cell">RAM</th>
                        <th class="d-none d-sm-table-cell">Disco Duro</th>
                        <th class="d-none d-sm-table-cell">Procesador</th>
                        <th class="d-none d-sm-table-cell">Serie Monitor</th>
                        <th class="d-none d-sm-table-cell">Office Versión</th>
                        <th class="d-none d-sm-table-cell">Cambio Batería</th>
                        <th class="d-none d-sm-table-cell">Modelo NB</th>
                        <th class="d-none d-sm-table-cell">Número Serie NB</th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th class="d-none d-sm-table-cell">Acciones</th>
                    </tr>
                </thead>
                <!-- Aqui madamos a llamar el archivo con el numero 2 del backend que se encarga de consultar -->
                <tbody id="tableBody">
                    <?php include 'backend/InvEquiposCompu/InvEquipoCompu2.php'; ?>
                </tbody>
            </table>
        </div>
        
        <!-- numero de paginas -->
        <nav>
        <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <li class="page-item <?php if ($i == $paginaActual) echo 'active'; ?>">
                        <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
</body>

</html>