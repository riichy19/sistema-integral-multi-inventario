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
    <script src="Js/compras/insertar.js"></script>
    <script src="Js/compras/eliminar.js"></script>
    <script src="Js/compras/editar.js"></script>
    <script src="Js/compras/filtrar.js"></script>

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
        <h1>Sistema Integral de Compras.</h1>

        <a href="logout.php"><img src="img/poder1.png" class="Cerrar-img"></a>
        <div class="select-container">
            Búsqueda Por:
            <select id="filterType">
                <option value="Id">ID</option>
                <option value="Articulo">Articulo</option>
                <option value="comprados">Articulos comprados</option>
                <option value="empresa">Empresa</option>
                <option value="area">Área</option>
                <option value="fecha">Fecha</option>
                <option value="tiProducto">Tipo de producto</option>
                <option value="Proveedor">Proveedor 1</option>
                <option value="precioUno">Precio 1</option>
            </select>
            <input placeholder="Buscar" type="search" id="filterValue">
            <button class="small-button" onclick="filterData()">
                <img src="img/lupa.png" width="17px" height="17px"> Buscar
            </button>
            <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal"><img
                    src="img/registro.png" width="17px" height="17px"> Nuevo Registro</button>
            <button type="button" class="small-button" onclick="window.location.href='grafica.php';"><img
                    src="img/grafico1.png" width="25px" height="23px"> Graficas</button>
            <a href='../src/backend/compras/GenerarExcel.php' class='btn btn-light'><img src="img/sobresalir.png" width="27px" height="27px"></a>


        </div>
        <!--ventana Modal para Nuevo Registro -->
        <div class="modal fade" id="nuevoRegistroModal" tabindex="-1" aria-labelledby="nuevoRegistroModalLabel"
            aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="nuevoRegistroModalLabel">Nuevo registro de compras</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="nuevoRegistroForm">
                            <div class="form-group">
                                <label for="id">ID</label>
                                <input type="number" class="form-control" placeholder="Se llena solo" id="id" name="id" readonly>
                            </div>
                            <div class="form-group">
                                <label for="fecha">Fecha de la compra</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" required>
                            </div>
                            <div class="form-group">
                                <label for="articu">Articulo comprado</label>
                                <input type="text" class="form-control" id="articu" placeholder="Nombre del articulo" name="articu" required>
                            </div>
                            <div class="form-group">
                                <label for="articuComprados">cantidad de articulos comprados</label>
                                <input type="number" class="form-control" placeholder="Cantidad de productos" id="articuComprados" name="articuComprados"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="proveeuno">Nombre del Proveedor 1 de la compra</label>
                                <input type="text" class="form-control" placeholder="Nombre del proveedor" id="proveeuno" name="proveeuno" required>
                            </div>
                            <div class="form-group">
                                <label for="preciouno">Precio 1 de la compra</label>
                                <input type="number" class="form-control" placeholder="Precio del producto" id="preciouno" name="preciouno" required>
                            </div>
                            <div class="form-group">
                                <label for="proveedos">Nombre del Proveedor 2 de la compra</label>
                                <input type="text" class="form-control" id="proveedos" placeholder="Nombre del segundo proveedor" name="proveedos" required>
                            </div>
                            <div class="form-group">
                                <label for="preciodos">Precio 2 de la compra</label>
                                <input type="number" class="form-control" id="preciodos" placeholder="Precio del segundo proveedor" name="preciodos" required>
                            </div>
                            <div class="form-group">
                                <label for="proveetres">Nombre del Proveedor 3 de la compra</label>
                                <input type="text" class="form-control" id="proveetres" placeholder="Nombre del tercer Proveedor" name="proveetres" required>
                            </div>
                            <div class="form-group">
                                <label for="preciotres">Precio 3 de la compra</label>
                                <input type="number" class="form-control" id="preciotres" placeholder="Precio del segundo proveedor" name="preciotres" required>
                            </div>
                            <div class="form-group">
                                <label for="precioTotal">Ingrese el precio total de la compra</label>
                                <input type="number" class="form-control" placeholder="Precio total" id="precioTotal" name="precioTotal">
                            </div>
                            <div class="form-group">
                                <label for="tipoProducto">Tipo de producto telefonia, consumibles, servicios
                                    etc.</label>
                                <input type="text" class="form-control" id="tipoProducto" placeholder="Telefonia, consumibles, servicios etc." name="tipoProducto" required>
                            </div>
                            <div class="form-group">
                                <label for="empres">Empresa</label>
                                <input type="text" class="form-control" id="empres" placeholder="Nombre de la empresa" name="empres" required>
                            </div>
                            <div class="form-group">
                                <label for="area">Area</label>
                                <input type="text" class="form-control" id="area" placeholder="Nombre del area" name="area" required>
                            </div>
                            <div class="form-group">
                                <label for="usuari">usuario</label>
                                <input type="text" class="form-control" placeholder="Nombre del usuario" id="usuari" name="usuari">
                            </div>
                            <div class="form-group">
                                <label for="observa">Observaciones</label>
                                <input type="text" class="form-control" placeholder="Observaciones" id="observa" name="observa">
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

        <!-- ventana MODAL EDITAR -->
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
                        <form id="editarRegistroForm" action="backend/compras/editar.php" method="POST">
                            <div class="form-group">
                                <label for="edit_id">ID</label>
                                <input type="number" class="form-control" id="edit_id" name="edit_id" readonly>
                            </div>
                            <div class="form-group">
                                <label for="edit_fecha">Fecha</label>
                                <input type="date" class="form-control" id="edit_fecha" name="fecha" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_articu">Articulo</label>
                                <input type="text" class="form-control" id="edit_articu" name="articu" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_articuComprados">Articulo comprados</label>
                                <input type="number" class="form-control" id="edit_articuComprados"
                                    name="articuComprados" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_proveeuno">Proveedor 1</label>
                                <input type="text" class="form-control" id="edit_proveeuno" name="proveeuno" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_preciouno">Precio 1</label>
                                <input type="number" class="form-control" id="edit_preciouno" name="preciouno" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_precioTotal">Precio Total</label>
                                <input type="number" class="form-control" id="edit_precioTotal" name="precio_total">
                            </div>
                            <div class="form-group">
                                <label for="edit_proveedos">Proveedor 2</label>
                                <input type="text" class="form-control" id="edit_proveedos" name="proveedos" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_preciodos">Precio 2</label>
                                <input type="number" class="form-control" id="edit_preciodos" name="preciodos" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_proveetres">Proveedor 3</label>
                                <input type="text" class="form-control" id="edit_proveetres" name="proveetres" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_preciotres">Precio 3</label>
                                <input type="number" class="form-control" id="edit_preciotres" name="preciotres"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="edit_tipoProducto">Tipo de producto</label>
                                <input type="text" class="form-control" id="edit_tipoProducto" name="tipoProducto"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="edit_empres">Empresa</label>
                                <input type="text" class="form-control" id="edit_empres" name="empres" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_area">Area</label>
                                <input type="text" class="form-control" id="edit_area" name="area" required>
                            </div>
                            <div class="form-group">
                                <label for="edit_usuari">Usuario</label>
                                <input type="text" class="form-control" id="edit_usuari" name="usuari">
                            </div>
                            <div class="form-group">
                                <label for="edit_observa">Observaciones</label>
                                <input type="text" class="form-control" id="edit_observa" name="observa">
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
            <table class="styled-table table-striped table-hover">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell">ID</th>
                        <th class="d-none d-sm-table-cell">Fecha</th>
                        <th class="d-none d-sm-table-cell">Articulo</th>
                        <th class="d-none d-sm-table-cell">Articulos comprados</th>
                        <th class="d-none d-sm-table-cell">Proveedor 1</th>
                        <th class="d-none d-sm-table-cell">Precio 1</th>
                        <th class="d-none d-sm-table-cell">Precio Total</th>
                        <th class="d-none d-sm-table-cell">Proveedor 2</th>
                        <th class="d-none d-sm-table-cell">Precio 2</th>
                        <th class="d-none d-sm-table-cell">Proveedor 3</th>
                        <th class="d-none d-sm-table-cell">Precio 3</th>
                        <th class="d-none d-sm-table-cell">tipo de producto</th>
                        <th class="d-none d-sm-table-cell">Empresa</th>
                        <th class="d-none d-sm-table-cell">Area</th>
                        <th class="d-none d-sm-table-cell">Usuario</th>
                        <th class="d-none d-sm-table-cell">Observaciones</th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th class="d-none d-sm-table-cell">Acciones</th>
                    </tr>
                </thead>
                                <!-- Aqui madamos a llamar el archivo con el numero 2 del backend que se encarga de consultar -->
                <tbody id="tableBody">
                    <?php include 'backend/compras/Compras2.php'; ?>
                </tbody>
            </table>
        </div>

                <!-- numero de paginas -->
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
