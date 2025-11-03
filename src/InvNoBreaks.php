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
    <!-- FILTROS-->
    <script src="Js/NoBreaks/filtro.js"> </script>
<!-- NUEVOS REGISTROS -->
    <script src="Js/NoBreaks/insertar.js"> </script>
<!--ELIMINAR -->
    <script src="Js/NoBreaks/eliminar.js"> </script>
<!-- -->
    <script src="Js/NoBreaks/editar.js"> </script>
</head>
<body>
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
        <p>Inventario de NoBreak´s del personal de la empresa UNIPARTS S.A de C.V</p>
        <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>

        <div class="select-container">
            <label>Tabla de NoBreak´s:</label><br>
            Busqueda Por:
            <select id="filterType">
                <option value="Modelo">Modelo</option>
                <option value="Funciona">Funcion</option>
                <option value="NumSerie">Numero Serie</option>
                <option value="area">Area</option>
                <option value="sucursal">Sucursal</option>
                <option value="fechaBaterias">Fecha Cambio baterias</option>
            </select>
            <input placeholder="Buscar" type="search" id="filterValue">
            <button class="small-button" onclick="filterData()"><img src="img/lupa.png" width="17px" height="17px"> Buscar</button>
            <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal"><img src="img/registro.png" width="17px" height="17px"> Nuevo Registro</button>
            <a href='../src/backend/NoBreaks/GenerarExcel.php' class='btn btn-light'><img src="img/sobresalir.png" width="27px" height="27px"></a>

        </div>
        <!-- Modal para Nuevo Registro -->
        <div class="modal fade" id="nuevoRegistroModal" tabindex="-1" aria-labelledby="nuevoRegistroModalLabel" aria-hidden="true">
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
                                <label for="id">ID</label>
                                <input type="number" placeholder="Ingresa el ultimo ID de la tabla" class="form-control" id="id" name="id" required>
                            </div>
                            <div class="form-group">
                                <label for="enfuncion">¿Esta en funcion?</label>
                                <select class="form-control" id="enfuncion" name="enfuncion" required>
                                        <option>NO</option>
                                        <option>SI</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="modelo">Modelo del NoBreak</label>
                                <input type="text" placeholder="Escribe el modelo del NoBreak" class="form-control" id="modelo" name="modelo" required>
                            </div>
                            <div class="form-group">
                                <label for="nuSerie">Numero de serie del NoBreak</label>
                                <input type="text" placeholder="Escribe el numero de serie del NoBreak" class="form-control" id="nuSerie" name="nuSerie" required>
                            </div>
                            <div class="form-group">
                                <label for="area">Area donde esta</label>
                                <input type="text" placeholder="Escribe el area de donde se ubica" class="form-control" id="area" name="area" required>
                            </div>
                            <div class="form-group">
                                <label for="sucursal">Sucursal</label>
                                <select class="form-control" id="sucursal" name="sucursal" required>
                                        <option>CDMX,MATRIZ</option>
                                        <option>Guadalajara, Jalísco</option>
                                        <option>Mérida, Yucatán</option>
                                        <option>Monterrey, Nuevo León</option>
                                        <option>Querétaro, Querétaro.</option>
                                        <option>TIENDA, UNAM,CDMX</option>
                                    </select>
                            </div>
                            <div class="form-group">
                                <label for="cambiBateria">Cambio de Bateria del NoBreak</label>
                                <input type="text" placeholder="Fecha del cambio de bateria" class="form-control" id="cambiBateria" name="cambiBateria" required>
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
        <div class="modal fade" id="editarRegistroModal" tabindex="-1" aria-labelledby="editarRegistroModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editarRegistroModalLabel">Editar Registro</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                    </div>
                    <div class="modal-body">
                        <form id="editarRegistroForm" action="backend/NoBreaks/update_registro.php" method="POST">
                        <div class="form-group">
                                <label for="Edit_id">ID</label>
                                <input type="number" class="form-control" id="Edit_id" name="Edit_id" readonly>
                            </div>
                            <div class="form-group">
                                <label for="Edit_enfuncion">¿Esta en funcion?</label>
                                <select class="form-control" id="Edit_enfuncion" name="Edit_enfuncion" required>
                                        <option>NO</option>
                                        <option>SI</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="Edit_modelo">Modelo del NoBreak</label>
                                <input type="text" class="form-control" id="Edit_modelo" name="Edit_modelo" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_nuSerie">Numero de Serie del NoBreak</label>
                                <input type="text" class="form-control" id="Edit_nuSerie" name="Edit_nuSerie" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_area">Area donde esta</label>
                                <input type="text" class="form-control" id="Edit_area" name="Edit_area" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_sucursal">Sucursal</label>
                                <select class="form-control" id="Edit_sucursal" name="Edit_sucursal" required>
                                        <option>CDMX,MATRIZ</option>
                                        <option>Guadalajara, Jalísco</option>
                                        <option>Mérida, Yucatán</option>
                                        <option>Monterrey, Nuevo León</option>
                                        <option>Querétaro, Querétaro.</option>
                                        <option>TIENDA, UNAM,CDMX</option>
                                </select>

                            </div>
                            <div class="form-group">
                                <label for="Edit_cambiBateria">Cambio de Bateria del NoBreak</label>
                                <input type="text" class="form-control" id="Edit_cambiBateria" name="Edit_cambiBateria" required>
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
                        <th class="d-none d-sm-table-cell">ID</th>
                        <th class="d-none d-sm-table-cell">En funcion</th>
                        <th class="d-none d-sm-table-cell">Modelo</th>
                        <th class="d-none d-sm-table-cell">Num Serie</th>
                        <th class="d-none d-sm-table-cell">Area</th>
                        <th class="d-none d-sm-table-cell">Sucursal</th>
                        <th class="d-none d-sm-table-cell">Cambio Baterias</th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th class="d-none d-sm-table-cell">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php include 'backend/NoBreaks/InvNoBreaks2.php' ?>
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
