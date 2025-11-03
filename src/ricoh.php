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
    <link rel="stylesheet" href="style/css/Principal2.css">
    <link rel="stylesheet" href="style/css/tablaCelular.css">
    <link rel="stylesheet" href="style/css/nav.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- INSERTAR DATOS -->

</head>

<body>
    <script src="Js/ricohs/insert.js"></script>
    <script src="Js/ricohs/delete.js"></script>
    <script src="Js/ricohs/update.js"></script>
    <div class="sidebar">
        <h2>UNIPARTS</h2>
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
    <div class="container-sm">
        <h1>Sistema Integral Multi-Inventario.</h1>
        <p>Analisis de las impresoras RICOH</p>
        <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>

        <div class="select-container">

            <button type="button" class="small-button mx-4" data-toggle="modal" data-target="#nuevoRegistroModal"><img
                    src="img/registro.png" width="17px" height="17px"> Nuevo
                Registro</button><!-- Botón para abrir la ventana modal -->
            <!-- Botón para abrir la ventana modal -->
            <a href="#" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modeloModal">
                Reporte de Ricoh
            </a>

            <!-- REPORTE VENTANA MODAL  -->
            <div class="modal fade" id="modeloModal" tabindex="-1" role="dialog" aria-labelledby="modeloModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modeloModalLabel">Ingrese el modelo Ricoh</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="formRicoh" method="POST" action="../src/backend/ricohs/GenerarExcel.php">
                                <div class="form-group">
                                    <label for="modeloRicoh">Modelo Ricoh</label>
                                    <input type="text" class="form-control" id="modeloRicoh" name="modelo" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Generar Reporte</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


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
                            <div class="form-group">
                                <label for="fecha">Fecha</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" required>
                            </div>
                            <div class="form-group">
                                <label for="modelo">Modelo de la impresora RICOH</label>
                                <select class="form-control" id="modelo" name="modelo" required>
                                        <option>RICOH 501</option>
                                        <option>RICOH 4055</option>
                                    </select>
                            </div>
                            <div class="form-group">
                                <label for="lectAnte">Lectura Anterior</label>
                                <input type="number" id="lectAnte" name="lectAnte" class="form-control"
                                    placeholder="Lectura Anterior">
                            </div>
                            <div class="form-group">
                                <label for="LectuActual">Lectura Actual</label>
                                <input type="number" id="LectuActual" name="LectuActual" class="form-control"
                                    placeholder="Lectura Actual">
                            </div>
                            <div class="form-group">
                                <label for="dif">Diferencia (Se llena en automático este campo)</label>
                                <input type="text" id="dif" name="dif" class="form-control" placeholder="Diferencia"
                                    readonly>
                            </div>

                            <div class="form-group">
                                <label for="PersoLectura">Personal Toma Lectura</label>
                                <input type="text" placeholder="Personal que tomo la lectura" class="form-control"
                                    id="PersoLectura" name="PersoLectura" required>
                            </div>
                            <div class="form-group">
                                <label for="activi">Actividad</label>
                                <input type="text" class="form-control" id="activi" name="activi">
                            </div>
                            <div class="form-group">
                                <label for="observa">Observaciones</label>
                                <input type="text" placeholder="Observaciones" class="form-control" id="observa"
                                    name="observa">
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

        <!-- MODAL EDITAR -->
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
                        <form id="editarRegistroForm" method="POST">
                            <input type="hidden" id="id-edit" name="id-edit">

                            <div class="form-group">
                                <label for="fecha-edit">Fecha</label>
                                <input type="date" class="form-control" id="fecha-edit" name="fecha-edit" required>
                            </div>
                            <div class="form-group">
                                <label for="modelo-edit">Modelo</label>
                                <input type="text" class="form-control" id="modelo-edit" name="modelo-edit" required>
                            </div>
                            <div class="form-group">
                                <label for="lectAnte-edit">Lectura Anterior</label>
                                <input type="text" class="form-control" id="lectAnte-edit" name="lectAnte-edit"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="LectuActual-edit">Lectura Actual</label>
                                <input type="text" class="form-control" id="LectuActual-edit" name="LectuActual-edit"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="dif-edit">Diferencia (Se llena en automatico este campo)</label>
                                <input type="number" class="form-control" id="dif-edit" name="dif-edit" readonly>
                            </div>
                            <div class="form-group">
                                <label for="PersoLectura-edit">Personal Toma Lectura</label>
                                <input type="text" class="form-control" id="PersoLectura-edit" name="PersoLectura-edit"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="activi-edit">Actividad</label>
                                <input type="text" class="form-control" id="activi-edit" name="activi-edit">
                            </div>
                            <div class="form-group">
                                <label for="observa-edit">Observaciones</label>
                                <input type="text" class="form-control" id="observa-edit" name="observa-edit">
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

        <div class="table-container">
            <table class="styled-table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha</th>
                        <th>Modelo</th>
                        <th>Lectura Anterior</th>
                        <th>Lectura Actual</th>
                        <th>Diferencia</th>
                        <th>Personal que tomo lectura</th>
                        <th>Actividad</th>
                        <th>Observaciones</th>
                        <th></th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php include 'backend/ricohs/ricoh2.php' ?>
                </tbody>
            </table>
        </div>
        <div class="pagination justify-content-center">
            <?php if ($currentPage > 1): ?>
                <a href="?page=<?= $currentPage - 1 ?>&field=<?= $filterType ?>&query=<?= urlencode($filterValue) ?>">« Anterior</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?= $i ?>&field=<?= $filterType ?>&query=<?= urlencode($filterValue) ?>" <?= $i == $currentPage ? 'class="active"' : '' ?>>
                    <?= $i ?>
                </a>
            <?php endfor; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a href="?page=<?= $currentPage + 1 ?>&field=<?= $filterType ?>&query=<?= urlencode($filterValue) ?>">Siguiente »</a>
            <?php endif; ?>
        </div>
    </div>

</body>

</html>