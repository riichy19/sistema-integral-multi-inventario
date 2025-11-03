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
        <h3>Bitacora de respaldos de la CPU de respaldos</h3>
        <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>

        <div class="select-container">
            <br>
            <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal"><img src="img/registro.png" width="17px" height="17px"> Nueva carpeta</button>
            <a href='../src/backend/historialRespaldos/generarExcel.php' class='btn btn-light'><img src="img/sobresalir.png" width="30px" height="30px"></a>
        </div>

        <div class="table-container table-responsive">
            <table class="styled-table table-striped table-hover">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell">ID</th>
                        <th class="d-none d-sm-table-cell">carpetas 2025</th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th class="d-none d-sm-table-cell">Enero</th>
                        <th class="d-none d-sm-table-cell">Febrero  </th>
                        <th class="d-none d-sm-table-cell">Marzo  </th>
                        <th class="d-none d-sm-table-cell">Abril  </th>
                        <th class="d-none d-sm-table-cell">Mayo  </th>
                        <th class="d-none d-sm-table-cell">Junio  </th>
                        <th class="d-none d-sm-table-cell">Julio  </th>
                        <th class="d-none d-sm-table-cell">Agosto</th>
                        <th class="d-none d-sm-table-cell">Septiembre</th>
                        <th class="d-none d-sm-table-cell">Octubre</th>
                        <th class="d-none d-sm-table-cell">Noviembre</th>
                        <th class="d-none d-sm-table-cell">Diciembre</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php include 'backend/historialRespaldos/historialRespaldos2.php';?>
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
     <!-- Modal para Nuevo Registro -->
     <div class="modal fade" id="nuevoRegistroModal" tabindex="-1" aria-labelledby="nuevoRegistroModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="nuevoRegistroModalLabel">Nuevo Registro de carpeta</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="nuevoRegistroForm">
                        <div class="form-group">
                            <label for="nombreCarpe">Nombre de la carpeta</label>
                            <input  type="text"class="form-control" id="nombreCarpe" placeholder="Nombre de la carpeta" name="nombreCarpe" required 
                                pattern="[A-Za-z0-9 ]+" 
                                title="Solo se permiten letras, números y espacios">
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

    <script src="Js/historialRespaldos/checkbox.js"></script>
    <script src="Js/historialRespaldos/desmarca.js"></script>
    <script src="Js/historialRespaldos/insertar.js"></script>
    <script>
        document.querySelector('.btn-success').addEventListener('click', function() {
            window.location.href = 'historialRespaldos/enerarExcel.php';
        });
    </script>

</body>
</html>
