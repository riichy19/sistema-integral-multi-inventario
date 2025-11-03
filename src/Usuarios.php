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
        <h3>USUARIOS</h3><br>
        <p>Gestion de Usuarios</p>
        <a href="logout.php"><img src="img/poder1.png" class="Cerrar-img"></a>

        <div class="select-container">
            <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal"><img src="img/persona-de-libre-dedicacion.png" width="12px" height="12px"> Nuevo Usuario</button>
            <button type="button" class="small-button" onclick="verificarContrasena()"><img src="img/candado.png" width="17px" height="17px"> Contraseñas de usuarios</button>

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
                                <input type="number" class="form-control" id="id" name="id" required>
                            </div>
                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" class="form-control" placeholder="Nombre completo" id="nombre" name="nombre" required>
                            </div>
                            <div class="form-group">
                                <label for="usuario">Usuario</label>
                                <input type="text" class="form-control" placeholder="Nombre de usuario" id="usuario" name="usuario" required>
                            </div>
                            <div class="form-group">
                                <label for="contrasena">contraseña</label>
                                <input type="password" class="form-control" placeholder="Contraseña" id="contrasena" name="contrasena" required>
                            </div>
                            <div class="form-group">
                                <label for="nivel">Nivel</label>
                                <select class="form-control" id="nivel" name="nivel" required>
                                        <option>admin</option>
                                        <option>cliente</option>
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
                                <label for="Edit_nombre">Nombre</label>
                                <input type="text" class="form-control" id="Edit_nombre" name="Edit_nombre" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_Usuario">Usuario</label>
                                <input type="text" class="form-control" id="Edit_Usuario" name="Edit_Usuario" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_contra">Contraseña</label>
                                <input type="text" class="form-control" id="Edit_contra" name="Edit_contra" required>
                            </div>
                            <div class="form-group">
                                <label for="Edit_nivel">Nivel</label>
                                <select class="form-control" id="Edit_nivel" name="Edit_nivel" required>
                                    <option>admin</option>
                                    <option>cliente</option>
                                </select>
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
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th>Contraseña</th>
                        <th>Nivel</th>
                        <th></th>
                        <th></th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php include 'backend/Usuarios/Usuarios2.php'; ?>
                </tbody>
            </table>
        </div>
    </div>
    <!-- NUEVOS REGISTROS -->
<script>
    function submitNuevoRegistro() {
        var formData = $('#nuevoRegistroForm').serialize();

        $.ajax({
            type: 'POST',
            url: 'backend/Usuarios/nuevoRegistroUsu.php',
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
        $(document).ready(function() {
            $('.eliminar-button').click(function() {
                // Obtener el ID del registro a eliminar
                var id = $(this).data('id');

                // Confirmar si el usuario quiere eliminar el registro
                if (confirm('¿Estás seguro de que deseas eliminar este registro?')) {
                    // Enviar la solicitud AJAX para eliminar el registro
                    $.ajax({
                        url: 'backend/Usuarios/eliminar_registro.php',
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

<script>
        $(document).ready(function() {
            // Manejar el clic en el botón de editar
            $('.editar-button').on('click', function() {
                var row = $(this).closest('tr');
                var id = row.find('td:eq(0)').text().trim();
                
                // Asignar los valores al formulario del modal
                $('#Edit_id').val(id);
                $('#Edit_nombre').val(row.find('td:eq(1)').text().trim());
                $('#Edit_Usuario').val(row.find('td:eq(2)').text().trim());
                $('#Edit_contra').val(row.find('td:eq(3)').text().trim());
                $('#Edit_nivel').val(row.find('td:eq(4)').text().trim());

                // Mostrar el modal
                $('#editarRegistroModal').modal('show');
            });

            // Manejar el envío del formulario de edición
            $('#editarRegistroForm').on('submit', function(event) {
                event.preventDefault(); // Prevenir el envío normal del formulario
                
                var formData = $(this).serialize(); // Serializar los datos del formulario
                var formAction = 'backend/Usuarios/update_registro.php';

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
    <script>
        function verificarContrasena() {
            // Solicita la contraseña al usuario
            const password = prompt("Por favor ingresa tu contraseña para acceder:");

            if (password) {
                // Realiza una solicitud AJAX a PHP para verificar la contraseña
                fetch('backend/Directorio/verificarContrasena.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ password: password })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Si la contraseña es correcta, redirige al usuario
                        window.location.href = 'correContra.php';
                    } else {
                        // Si es incorrecta, muestra una alerta
                        alert("Contraseña incorrecta. No tienes permiso para acceder.");
                    }
                })
                .catch(error => console.error('Error:', error));
            } else {
                alert("Debes ingresar una contraseña para continuar.");
            }
        }
    </script>



</body>
</html>
