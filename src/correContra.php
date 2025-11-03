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
    <script src="Js/correoContra/insertar.js"></script>
    <script src="Js/correoContra/eliminar.js"></script>
    <script src="Js/correoContra/editar.js"></script>
    <script src="Js/correoContra/filtro.js"></script>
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
    <div class="content">
        <h1>Sistema Integral Multi-Inventario.</h1>
        <h6>Interfaz de correo electronicos y contraseñas de usuarios del personal UNIPARTS S.A de C.V</h6>
        <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>
        <div class="select-container">
            Búsqueda Por:
            <form method="GET" style="display: inline;">
                <select id="filterType" name="field">
                    <option value="nombre">Nombre</option> <!-- Usar 'nombre' en lugar de 'nombreCompl' -->
                    <option value="correo1">Correo</option> <!-- Este ya está bien -->
                </select>
                <input placeholder="Buscar" type="search" id="filterValue" name="query">
                <button class="small-button" type="submit">
                    <img src="img/lupa.png" width="17px" height="17px"> Buscar
                </button>
            </form>

            <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal"><img src="img/registro.png" width="17px" height="17px"> Nuevo Registro</button>
        </div>
        <!-- Modal para Nuevo Registro -->
        <div class="modal fade" id="nuevoRegistroModal" tabindex="-1" aria-labelledby="nuevoRegistroModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="nuevoRegistroModalLabel">Nuevo Registro correo electronico y contraseña</h5>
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
                                <label for="nombrecomple">Nombre completo</label>
                                <input type="text" class="form-control" id="nombrecomple" name="nombrecomple" required>
                            </div>
                            <div class="form-group">
                                <label for="correoelect">Correo Electronico</label>
                                <input type="email" class="form-control" id="correoelect" name="correoelect" required>
                            </div>
                            <div class="form-group">
                                <label for="primero">1° correo</label>
                                <input type="email" class="form-control" id="primero" name="primero" required>
                            </div>
                            <div class="form-group">
                                <label for="segundo">2° correo</label>
                                <input type="email" class="form-control" id="segundo" name="segundo">
                            </div>
                            <div class="form-group">
                                <label for="tercero">3° correo</label>
                                <input type="email" class="form-control" id="tercero" name="tercero">
                            </div>
                            <div class="form-group">
                                <label for="contrasena">Contraseñas</label>
                                <input type="password" class="form-control" id="contrasena" name="contrasena" required>
                            </div>
                            <div class="form-group">
                                <label for="observa">Observaciones</label>
                                <input type="text" class="form-control" id="observa" name="observa">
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
                    <form id="editarRegistroForm" action="backend/correContra/editar.php" method="POST">
                        <div class="form-group">
                            <label for="edit_id">ID</label>
                            <input type="number" class="form-control" id="edit_id" name="edit_id" readonly>
                        </div>
                        <div class="form-group">
                            <label for="Edit_nombrecomple">Nombre completo</label>
                            <input type="text" class="form-control" id="Edit_nombrecomple" name="Edit_nombrecomple" required>
                        </div>
                        <div class="form-group">
                            <label for="Edit_correoelect">Correo Electronico</label>
                            <input type="email" class="form-control" id="Edit_correoelect" name="Edit_correoelect" required>
                        </div>
                        <div class="form-group">
                            <label for="Edit_primero">1° correo</label>
                            <input type="email" class="form-control" id="Edit_primero" name="Edit_primero" required>
                        </div>
                        <div class="form-group">
                            <label for="Edit_segundo">2° correo</label>
                            <input type="email" class="form-control" id="Edit_segundo" name="Edit_segundo">
                        </div>
                        <div class="form-group">
                            <label for="Edit_tercero">3° correo</label>
                            <input type="email" class="form-control" id="Edit_tercero" name="Edit_tercero">
                        </div>
                        <div class="form-group">
                            <label for="Edit_contrasena">Contraseñas</label>
                            <input type="password" class="form-control" id="Edit_contrasena" name="Edit_contrasena" required>
                        </div>
                        <div class="form-group">
                            <label for="Edit_observa">Observaciones</label>
                            <input type="text" class="form-control" id="Edit_observa" name="Edit_observa" required>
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
            <table class="styled-table table-striped table-hover">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell">ID</th>
                        <th class="d-none d-sm-table-cell">Nombre completo</th>
                        <th class="d-none d-sm-table-cell">1° correo</th>
                        <th class="d-none d-sm-table-cell">2° correo</th>
                        <th class="d-none d-sm-table-cell">3° correo</th>
                        <th class="d-none d-sm-table-cell">4° correo</th>
                        <th class="d-none d-sm-table-cell">contraseña</th>
                        <th class="d-none d-sm-table-cell">Observaciones</th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th class="d-none d-sm-table-cell">Acciones</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php include 'backend/correContra/correContra2.php';?>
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
