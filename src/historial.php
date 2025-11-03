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
        <p>Historial de todos los equipos de computo UNIPARTS.</p>
        <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>

        <div class="select-container">
            <br>
            Busqueda Por:
            <select id="filterType">
                <option value="personal">Personal</option>
                <option value="area">Area</option>
            </select>
            <input placeholder="Buscar" type="search" id="filterValue">
            <button class="small-button" onclick="filterData()"><img src="img/lupa.png" width="17px" height="17px"> Buscar</button>
            <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal"><img src="img/registro.png" width="17px" height="17px"> Nuevo registro de Historial.</button>
            <button type="button" class="small-button" onclick="window.location.href='historialRespaldos.php';"><img src="img/historial-de-transacciones.png" width="17px" height="17px"> historial/Respaldos</button>
            <a href='../src/backend/historial/GenerarExcel.php' class='btn btn-light'><img src="img/sobresalir.png" width="27px" height="27px"></a>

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
                                <label for="fecha">Fecha</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" required>
                            </div>
                            <div class="form-group">
                                <label for="motivo">Motivo</label>
                                <input type="text" placeholder="Escribe el Motivo" class="form-control" id="motivo" name="motivo" required>
                            </div>
                            <div class="form-group">
                                <label for="numFormateos">Numeros de formateos</label>
                                <input type="number" placeholder="Numero de formateos" class="form-control" id="numFormateos" name="numFormateos" required>
                            </div>
                            <div class="form-group">
                                <label for="fechFormateos">Fecha de Formateos</label>
                                <input type="date" class="form-control" id="fechFormateos" name="fechFormateos" required>
                            </div>
                            <div class="form-group">
                                <label for="area">Area</label>
                                <input type="text" placeholder="Area de trabajo" class="form-control" id="area" name="area" required>
                            </div>
                            <div class="form-group">
                                <label for="personal">Personal</label>
                                <input type="text" placeholder="Nombre del personal" class="form-control" id="personal" name="personal" required>
                            </div>
                            <div class="form-group">
                                <label for="lugar_estado">Sucursal</label>
                                    <select class="form-control" id="lugar_estado" name="lugar_estado" required>
                                        <option>CDMX,MATRIZ</option>
                                        <option>Guadalajara, Jalísco</option>
                                        <option>Mérida, Yucatán</option>
                                        <option>Monterrey, Nuevo León</option>
                                        <option>Querétaro, Querétaro.</option>
                                        <option>TIENDA, UNAM,CDMX</option>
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

        <div class="table-container">
            <table class="styled-table table-striped table-hover">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell">Fecha</th>
                        <th class="d-none d-sm-table-cell">Motivo</th>
                        <th class="d-none d-sm-table-cell">Numero de Formateos</th>
                        <th class="d-none d-sm-table-cell">Fecha de formateos</th>
                        <th class="d-none d-sm-table-cell">Area</th>
                        <th class="d-none d-sm-table-cell">Personal</th>
                        <th class="d-none d-sm-table-cell">Sucursal</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php include 'backend/historial/historial2.php';?>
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
    <script>
        function submitNuevoRegistro() {
        var formData = $('#nuevoRegistroForm').serialize();

            $.ajax({
                type: 'POST',
                url: 'backend/historial/insertar.php',
                data: formData,
                success: function(response) {
                    alert('Registro guardado exitosamente.');
                    $('#nuevoRegistroModal').modal('hide');
                    // Aquí puedes actualizar la tabla con el nuevo registro, o recargar la página
                    location.reload();
                },
                error: function() {
                    alert('Hubo un error al guardar el registro.');
                }
            });
        }
    </script>
    <script>
        function filterData() {
            var filterType = document.getElementById("filterType").value;
            var filterValue = document.getElementById("filterValue").value;

            // Crear objeto XMLHttpRequest
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "backend/Filters/filterHistorial.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

            // Manejar la respuesta del servidor
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("tableBody").innerHTML = xhr.responseText;
                }
            };

            // Enviar la solicitud con los parámetros
            xhr.send("filterType=" + filterType + "&filterValue=" + filterValue);
        }
    </script>

</body>
</html>
