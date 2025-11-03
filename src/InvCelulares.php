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
    <!-- FILTRO-->
    <script src="Js/invCelulares/filtro.js">  </script>
<!--ELIMINAR REGISTROS-->
    <script src="Js/invCelulares/eliminar.js"> </script>
<!--EDITAR REGISTROS -->
    <script src="Js/invCelulares/editar.js"> </script>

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
        <p>Inventario de los Equipos de Celulares del personal de la empresa UNIPARTS S.A de C.V</p>
        <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>

        <div class="select-container">
            <label>Tabla de Equipos Telefonicos del personal:</label> <br>
            Busqueda Por:
            <form method="GET" style="display: inline;">
                <select id="filterType" name="field">
                <option value="responsable">Responsable del tel</option>               
                <option value="sucursal">Sucursal</option>
                <option value="modelo">Modelo</option>
                <option value="imei">IMEI</option>
                <option value="ns">Numero de Serie</option>
                <option value="plan">Plan de datos</option>
                </select>
                <input placeholder="Buscar" type="search" id="filterValue" name="query">
                <button class="small-button" type="submit">
                    <img src="img/lupa.png" width="17px" height="17px"> Buscar
                </button>
            </form>

            <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal"><img src="img/registro.png" width="17px" height="17px"> Nuevo Registro</button>
            <a href='../src/backend/InvCelulares/GenerarExcel.php' class='btn btn-light'><img src="img/sobresalir.png" width="27px" height="27px"></a>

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
                                <label for="responsa">Responsable del equipo</label>
                                <input type="text" placeholder="Responsable de equipo" class="form-control" id="responsa" name="responsa" required>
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
                                <label for="modelo">Modelo del equipo</label>
                                <select class="form-control" id="modelo" name="modelo" required>
                                        <option>REDMI NOTE 13 PRO</option>
                                        <option>ZTE AXON 50 LITE NEGRO</option>
                                        <option>Redmi 9C 64GB</option>
                                        <option>Redmi 13C Azul ATT 4GB RAM 128GB ROM</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="numerotel">Numero Telefonico del equipo</label>
                                <input type="text" placeholder="Numero de telefono del equipo" class="form-control" id="numerotel" name="numerotel" required>
                            </div>
                            <div class="form-group">
                                <label for="imei">IMEI</label>
                                <input type="text" placeholder="Escribe el IMEI" class="form-control" id="imei" name="imei" required>
                            </div>
                            <div class="form-group">
                                <label for="numeroSerie">Numero de Serie del equipo</label>
                                <input type="text" placeholder="Escribe el numero de serie del equipo" class="form-control" id="numeroSerie" name="numeroSerie" required>
                            </div>
                            <div class="form-group">
                                <label for="planDatos">Plan de Datos</label>
                                <select class="form-control" id="planDatos" name="planDatos" required>
                                        <option>ATT ARMALO NEGOCIOS 329 Control</option>
                                        <option>TP EMP SS 1.5 SS 24</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="descripcion">Descripcion del plan telefonico</label>
                                <select class="form-control" id="Edit_descripcion" name="Edit_descripcion" required>
                                        <option>Renta mensual con modulo Control. Llamadas ilimitadas a México,Canadá. 9GB incluidos con portabilidad 9GB</option>
                                        <option>Renta mensual con modulo control.</option>
                                </select>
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
    <!-- Nuevo registro. peticion de JavaScript al directorio insertar.php de la carpeta backend -->
        <script>
            function submitNuevoRegistro() {
            const formData = new FormData(document.getElementById("nuevoRegistroForm"));

            fetch('backend/InvCelulares/insertar.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(data); // Muestra el mensaje de éxito o error
                $('#nuevoRegistroModal').modal('hide'); // Cierra el modal
                // Aquí puedes recargar la tabla o actualizar la interfaz
            })
            .catch(error => {
                console.error("Error:", error);
            });
        }
        </script>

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
                        <form id="editarRegistroForm" action="backend/InvCelulares/update_registro.php" method="POST">
                        <div class="form-group">
                                <label for="Edit_id">ID</label>
                                <input type="number" class="form-control" id="Edit_id" name="Edit_id" readonly>
                            </div>
                            <div class="form-group">
                                <label for="Edit_responsable">Responsable del equipo</label>
                                <input type="text" class="form-control" id="Edit_responsable" name="Edit_responsable" required>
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
                                <label for="Edit_modelo">Modelo del equipo</label>
                                <select class="form-control" id="Edit_modelo" name="Edit_modelo" required>
                                        <option>REDMI NOTE 13 PRO</option>
                                        <option>ZTE AXON 50 LITE NEGRO</option>
                                        <option>Redmi 9C 64GB</option>
                                        <option>Redmi 13C Azul ATT 4GB RAM 128GB ROM</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="Edit_numerotel">Numero Telefonico</label>
                                <input type="text" class="form-control" id="Edit_numerotel" name="Edit_numerotel" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_imei">IMEI</label>
                                <input type="text" class="form-control" id="Edit_imei" name="Edit_imei" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_numeroSerie">Numero de Serie del equipo</label>
                                <input type="text" class="form-control" id="Edit_numeroSerie" name="Edit_numeroSerie" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_planDatos">Plan de Datos</label>
                                <select class="form-control" id="Edit_planDatos" name="Edit_planDatos" required>
                                        <option>ATT ARMALO NEGOCIOS 329 Control</option>
                                        <option>TP EMP SS 1.5 SS 24</option>
                                        
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="Edit_descripcion">Descripcion del plan telefonico</label>
                                <input type="text" class="form-control" id="Edit_descripcion" name="Edit_descripcion" required>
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
        <div class="table-container table-responsive">
            <table class="styled-table table-hover table-sm table-striped">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell">ID</th>
                        <th class="d-none d-sm-table-cell">Responsable</th>
                        <th class="d-none d-sm-table-cell">Sucursal</th>
                        <th class="d-none d-sm-table-cell">Modelo</th>
                        <th class="d-none d-sm-table-cell">Numero TEL</th>
                        <th class="d-none d-sm-table-cell">IMEI</th>
                        <th class="d-none d-sm-table-cell">Numero Serie</th>
                        <th class="d-none d-sm-table-cell">Plan de datos</th>
                        <th class="d-none d-sm-table-cell">Descripcion</th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th class="d-none d-sm-table-cell">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php include 'backend/InvCelulares/InvCelulares2.php'; ?>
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
