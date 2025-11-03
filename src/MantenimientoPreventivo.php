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
    <div class="container-fluid">
        <h1>Sistema Integral Multi-Inventario.</h1>
        <p>Mantenimientos Preventivos del personal de la empresa UNIPARTS S.A de C.V</p>
        <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>
        <div class="select-container">
            <label>Mantenimientos Preventivos:</label><br>
            Busqueda Por:
            <form method="GET" style="display: inline;">
                <select id="filterType" name="field">
                    <option value="nombre_equipo">Nombre del Equipo</option>
                    <option value="responsable_equipo">Responsable del Equipo</option>
                    <option value="responsable_mante">Responsable del Mantenimiento</option>
                    <option value="fecha_1erMant">1er Mantenimiento</option>
                    <option value="estado">Estado 1er Mantenimiento</option>
                    <option value="fecha_2doMant">2do Mantenimiento</option>
                    <option value="estado2">Estado 2do Mantenimiento</option>
                    <option value="observaciones">Observaciones</option>
                </select>
                <input placeholder="Buscar" type="search" id="filterValue" name="query">
                <button class="small-button" type="submit">
                    <img src="img/lupa.png" width="17px" height="17px"> Buscar
                </button>
            </form>

            <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal">
                <img src="img/registro.png" width="17px" height="17px"> Nuevo Registro
            </button>
            
            <a href='../src/backend/MantenimientosPre/generar_pdf.php' class='btn btn-light' target='_blank'>
                <img src="img/pdf.png" width="35px" height="35px">
            </a>
        </div>


        <!-- Modal para Nuevo Registro -->
        <div class="modal fade" id="nuevoRegistroModal" tabindex="-1" aria-labelledby="nuevoRegistroModalLabel" aria-hidden="true">
            <div class="modal-dialog ">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="nuevoRegistroModalLabel">Nuevo Registro de Mantenimiento</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                    </div>
                    <div class="modal-body">
                        <form id="nuevoRegistroForm">
                            <div class="form-group">
                                <label for="id">ID</label>
                                <input type="number" placeholder="Ingresa el Ultimo ID de la tabla" class="form-control" id="id" name="id" required>
                            </div>
                            <div class="form-group">
                                <label for="NoQuipo">Nombre del Equipo</label>
                                <input type="text" placeholder="Nombre del equipo" class="form-control" id="NoQuipo" name="NoQuipo" required>
                            </div>
                            <div class="form-group">
                                <label for="resEquipo">Responsable del Equipo</label>
                                <input type="text" placeholder="Nombre del responsable del equipo" class="form-control" id="resEquipo" name="resEquipo" required>
                            </div>
                            <div class="form-group">
                                <label for="resMante">Responsable del Mantenimiento</label>
                                <input type="text" placeholder="Nombre del responsable del Mantenimiento" class="form-control" id="resMante" name="resMante" required>

                            </div>
                            <div class="form-group">
                                <label for="primermantenimi">1er Mantenimieto</label>
                                <input type="date" placeholder="1er Mantenimiento" class="form-control" id="1mante" name="1mante">
                            </div>
                            <div class="form-group">
                                <label for="estado1Mante">Estado 1er Mantenimiento</label>
                                <select class="form-control" id="estado1Mante" name="estado1Mante" required>
                                        <option>REALIZADO</option>
                                        <option>PENDIENTE</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="segundoMante">2do Mantenimiento</label>
                                <input type="date" placeholder="2do Mantenimiento" class="form-control" id="2mante" name="2mante">
                            </div>
                            <div class="form-group">
                                <label for="segundoEstadoMante">Estado 2do Mantenimiento</label>
                                <select class="form-control" id="2estadoMante" name="2estadoMante" required>
                                        <option>REALIZADO</option>
                                        <option>PENDIENTE</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="observa">Observaciones</label>
                                <input type="text" placeholder="Observaciones" class="form-control" id="observa" name="observa">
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
                        <form id="editarRegistroForm" action="backend/MantenimientosPre/update_registro.php" method="POST">
                            <div class="form-group">
                                <label for="Edit_id">ID</label>
                                <input type="number" class="form-control" id="Edit_id" name="Edit_id" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_NoQuipo">Nombre del Equipo</label>
                                <input type="text" class="form-control" id="Edit_NoQuipo" name="Edit_NoQuipo" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_resEquipo">Responsable del Equipo</label>
                                <input type="text" class="form-control" id="Edit_resEquipo" name="Edit_resEquipo" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_resMante">Responsable del Mantenimiento</label>
                                <input type="text" class="form-control" id="Edit_resMante" name="Edit_resMante" required>

                            </div>
                            <div class="form-group">
                                <label for="Edit_1mante">1er Mantenimieto</label>
                                <input type="date" class="form-control" id="Edit_1mante" name="Edit_1mante" >
                            </div>
                            <div class="form-group">
                                <label for="Edit_estado1Mante">Estado 1er Mantenimiento</label>
                                <select class="form-control" id="Edit_estado1Mante" name="Edit_estado1Mante" required>
                                        <option>REALIZADO</option>
                                        <option>PENDIENTE</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="Edit_2mante">2do Mantenimiento</label>
                                <input type="date" class="form-control" id="Edit_2mante" name="Edit_2mante" >
                            </div>
                            <div class="form-group">
                                <label for="Edit_2estadoMante">Estado 2do Mantenimiento</label>
                                <select class="form-control" id="Edit_2estadoMante" name="Edit_2estadoMante" required>
                                        <option>REALIZADO</option>
                                        <option>PENDIENTE</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="Edit_observa">Observaciones</label>
                                <input type="text" class="form-control" id="Edit_observa" name="Edit_observa">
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
            <table class="styled-table table-hover table-sm  table-striped">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell">ID</th>
                        <th class="d-none d-sm-table-cell">Nombre del Equipo</th>
                        <th class="d-none d-sm-table-cell">Responsable del Equipo</th>
                        <th class="d-none d-sm-table-cell">Responsable del Mantenimiento</th>
                        <th class="d-none d-sm-table-cell">1er Mantenimiento</th>
                        <th class="d-none d-sm-table-cell">Estado 1er Mantenimiento</th>
                        <th class="d-none d-sm-table-cell">2do Mantenimiento</th>
                        <th class="d-none d-sm-table-cell">Estado 2do Mantenimiento</th>
                        <th class="d-none d-sm-table-cell">Observaciones</th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th class="d-none d-sm-table-cell">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php include 'backend/MantenimientosPre/MantenimientoPreventivo2.php';?>
                </tbody>
            </table>
        </div>
        <nav>
            <ul class="pagination justify-content-center">
                <?php if ($paginaActual > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagina=<?php echo $paginaActual - 1; ?>&field=<?php echo $searchField; ?>&query=<?php echo urlencode($searchQuery); ?>">Anterior</a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <li class="page-item <?php if ($i == $paginaActual) echo 'active'; ?>">
                        <a class="page-link" href="?pagina=<?php echo $i; ?>&field=<?php echo $searchField; ?>&query=<?php echo urlencode($searchQuery); ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($paginaActual < $totalPaginas): ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagina=<?php echo $paginaActual + 1; ?>&field=<?php echo $searchField; ?>&query=<?php echo urlencode($searchQuery); ?>">Siguiente</a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>

    </div>


<!-- FUNCION DE FILTRADO PARA EDITAR, ELIMINAR DEL script -->
    <script>
        function filterData() {
            var filterType = document.getElementById("filterType").value;
            var filterValue = document.getElementById("filterValue").value;
            var xhr = new XMLHttpRequest();
            xhr.open("POST", "backend/MantenimientosPre/MantenimientoPreventivo2.php", true);
            xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState == 4 && xhr.status == 200) {
                    document.getElementById("tableBody").innerHTML = xhr.responseText;

                    // Reasignar eventos después de cargar los datos
                    addEventListeners();
                }
            };
            xhr.send("filterType=" + filterType + "&filterValue=" + filterValue);
        }

        // Función para asignar eventos de clic a los botones después de filtrar
        function addEventListeners() {
            // Manejar la lógica de edición
            $('.editar-button').on('click', function () {
                var row = $(this).closest('tr');
                var id = row.find('td:eq(0)').text().trim();

                // Asignar los valores al formulario del modal
                $('#Edit_id').val(id);
                $('#Edit_NoQuipo').val(row.find('td:eq(1)').text().trim());
                $('#Edit_resEquipo').val(row.find('td:eq(2)').text().trim());
                $('#Edit_resMante').val(row.find('td:eq(3)').text().trim());
                $('#Edit_1mante').val(row.find('td:eq(4)').text().trim());
                $('#Edit_estado1Mante').val(row.find('td:eq(5)').text().trim());
                $('#Edit_2mante').val(row.find('td:eq(6)').text().trim());
                $('#Edit_2estadoMante').val(row.find('td:eq(7)').text().trim());
                $('#Edit_observa').val(row.find('td:eq(8)').text().trim());

                // Mostrar el modal
                $('#editarRegistroModal').modal('show');
            });

            // Manejar la lógica de eliminación
            $('.eliminar-button').on('click', function () {
                var id = $(this).data('id');
                if (confirm("¿Estás seguro de que deseas eliminar este registro?")) {
                    $.ajax({
                        type: 'POST',
                        url: './backend/MantenimientosPre/eliminar_registro.php',
                        data: { id: id },
                        success: function (response) {
                            alert(response);
                            filterData(); // Vuelve a cargar los datos filtrados
                        },
                        error: function () {
                            alert('Error al eliminar el registro.');
                        }
                    });
                }
            });
        }
        // Llamar a esta función una vez al cargar la página
        $(document).ready(function() {
            addEventListeners();
        });
    </script>
    <!-- NUEVOS REGISTROS DE USUARIOS O MantenimientoPreventivo-->
    <script>
        function submitNuevoRegistro() {
            var formData = $('#nuevoRegistroForm').serialize();
            
            $.ajax({
                type: 'POST',
                url: 'backend/MantenimientosPre/nuevoRegistroMante.php',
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
        <!--ELIMINAR LOS USUARIOS-->
    <script>
        $(document).ready(function() {
            $('.eliminar-button').click(function() {
                // Obtener el ID del registro a eliminar
                var id = $(this).data('id');

                // Confirmar si el usuario quiere eliminar el registro
                if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
                    // Enviar la solicitud AJAX para eliminar el registro
                    $.ajax({
                        url: 'backend/MantenimientosPre/eliminar_registro.php',
                        type: 'POST',
                        data: { id: id },
                        success: function(response) {
                            alert(response);
                            // Recargar la página para actualizar la tabla
                            location.reload();
                        },
                        error: function(xhr, status, error) {
                            alert('Error al eliminar el registro: ' + error);
                        }
                    });
                }
            });
        });        
    </script>
    <!-- EDITAR LOS REGISTROS-->
    <script>
        $(document).ready(function() {
            // Manejar el clic en el botón de editar
            $('.editar-button').on('click', function() {
                var row = $(this).closest('tr');
                var id = row.find('td:eq(0)').text().trim();
                
                // Asignar los valores al formulario del modal
                $('#Edit_id').val(id);
                $('#Edit_NoQuipo').val(row.find('td:eq(1)').text().trim());
                $('#Edit_resEquipo').val(row.find('td:eq(2)').text().trim());
                $('#Edit_resMante').val(row.find('td:eq(3)').text().trim());
                $('#Edit_1mante').val(row.find('td:eq(4)').text().trim());
                $('#Edit_estado1Mante').val(row.find('td:eq(5)').text().trim());
                $('#Edit_2mante').val(row.find('td:eq(6)').text().trim());
                $('#Edit_2estadosMante').val(row.find('td:eq(7)').text().trim());
                $('#Edit_observa').val(row.find('td:eq(8)').text().trim());

                // Mostrar el modal
                $('#editarRegistroModal').modal('show');
            });

            // Manejar el envío del formulario de edición
            $('#editarRegistroForm').on('submit', function(event) {
                event.preventDefault(); // Prevenir el envío normal del formulario
                
                var formData = $(this).serialize(); // Serializar los datos del formulario
                var formAction = 'backend/MantenimientosPre/update_registro.php';

                $.ajax({
                    type: 'POST',
                    url: formAction,
                    data: formData,
                    success: function(response) {
                        alert('Registro actualizado exitosamente.');
                        $('#editarRegistroModal').modal('hide');
                        location.reload(); // Recargar la página para reflejar los cambios
                    },
                    error: function() {
                        alert('Hubo un error al actualizar el registro.');
                    }
                });
            });
        });
    </script>
</body>
</html>
