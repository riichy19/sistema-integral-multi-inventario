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
    <script src="Js/impresoras/insertar.js"></script>
    <script src="Js/impresoras/editar.js"></script>
    <script src="Js/impresoras/eliminar.js"></script>
    <script src="Js/impresoras/filtro.js"></script>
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
        <p>Inventario de Impresoras del personal de la empresa UNIPARTS S.A de C.V</p>
        <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>

        <div class="select-container">
            <label>Tabla de Impresoras del personal:</label><br>
            Busqueda Por:
            <form method="GET" style="display: inline;">
                <select id="filterType" name="field">
                    <option value="marca">Marca</option>
                    <option value="modelo">Modelo</option>
                    <option value="numSerie">Numero Serie</option>
                    <option value="uso">Uso</option>
                    <option value="tipo">Tipo</option>
                    <option value="sucursal">Sucursal</option>
                    <option value="area">Area</option>
                </select>
                <input placeholder="Buscar" type="search" id="filterValue" name="query">
                <button class="small-button" type="submit">
                    <img src="img/lupa.png" width="17px" height="17px"> Buscar
                </button>
            </form>
            <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal"><img src="img/registro.png" width="17px" height="17px"> Nuevo Registro</button>
            <button type="button" class="btn btn-success btn-sm" onclick="window.location.href='ricoh.php';">RICOH</button>
            <a href='../src/backend/InvImpresoras/GenerarExcel.php' class='btn btn-light'><img src="img/sobresalir.png" width="27px" height="27px"></a>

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
                                <label for="marca">Marca de la impresora</label>
                                <input type="text" placeholder="Escribe la marca de la impresora" class="form-control" id="marca" name="marca" required>
                            </div>
                            <div class="form-group">
                                <label for="modelo">Modelo de la impresora</label>
                                <input type="text" placeholder="Escribe el modelo de la impresora" class="form-control" id="modelo" name="modelo" required>
                            </div>
                            <div class="form-group">
                                <label for="NuSerie">Numero Serie de la impresora</label>
                                <input type="text" placeholder="Escribe el numero de serie de la impresora" class="form-control" id="NuSerie" name="NuSerie" required>
                            </div>
                            <div class="form-group">
                                <label for="enUso">¿Se encuentra en uso?</label>
                                <select class="form-control" id="enUso" name="enUso" required>
                                        <option>SI</option>
                                        <option>NO</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="tipo">Tipo de tinta</label>
                                <select class="form-control" id="tipo" name="tipo" required>
                                        <option>Impresora solo TONER</option>
                                        <option>Impresora B/N & COLOR</option>
                                </select>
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
                                <label for="area">Area donde se encuentra</label>
                                <input type="text" placeholder="Escribe el Area de donde se encuentra" class="form-control" id="area" name="area" required>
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
    
        <div class="table-container table-responsive">
            <table class="styled-table table-hover table-sm table-striped">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell">ID</th>
                        <th class="d-none d-sm-table-cell">Marca</th>
                        <th class="d-none d-sm-table-cell">Modelo</th>
                        <th class="d-none d-sm-table-cell">Num Serie</th>
                        <th class="d-none d-sm-table-cell">En Uso</th>
                        <th class="d-none d-sm-table-cell">Tipo</th>
                        <th class="d-none d-sm-table-cell">Sucursal</th>
                        <th class="d-none d-sm-table-cell">Area</th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th >Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php include 'backend/InvImpresoras/InvImpresoras2.php'?>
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
                    <form id="editarRegistroForm" action="backend/InvImpresoras/update.php" method="POST">
                        <div class="form-group">
                            <label for="Edit_id">ID</label>
                            <input type="number" class="form-control" id="Edit_id" name="Edit_id" readonly>
                        </div>
                    
                        <div class="form-group">
                            <label for="Edit_marca">Marca de la impresora</label>
                            <input type="text" class="form-control" id="Edit_marca" name="Edit_marca" required>
                        </div>
                        <div class="form-group">
                            <label for="Edit_modelo">Modelo de la impresora</label>
                            <input type="text" class="form-control" id="Edit_modelo" name="Edit_modelo" required>
                        </div>
                        <div class="form-group">
                            <label for="Edit_Nuserie">Numero de serie de la impresora</label>
                            <input type="text" class="form-control" id="Edit_Nuserie" name="Edit_Nuserie" required>
                        </div>
                        <div class="form-group">
                            <label for="Edit_enUso">¿Se encuentra en uso?</label>
                            <select class="form-control" id="Edit_enUso" name="Edit_enUso" required>
                                <option>SI</option>
                                <option>NO</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="Edit_tipo">Tipo de tinta</label>
                            <select class="form-control" id="Edit_tipo" name="Edit_tipo" required>
                                <option>Impresora solo TONER</option>
                                <option>Impresora B/N & COLOR</option>
                            </select>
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
                            <label for="Edit_area">Área</label>
                            <input type="text" class="form-control" id="Edit_area" name="Edit_area" required>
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
    

</body>
</html>
