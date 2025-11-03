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
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style/css/Principal.css">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    
</head>
<body>
    <div class="sidebar ">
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

    <div class="container-xl">
        <center><h1>Bienvenido <?php echo htmlspecialchars($nombre); ?></center></h1>
        <center><p>Sistema Integral Multi-Inventario.</p></center><br>
        <div class="header-container">
            <a href="logout.php"><img src="img/poder1.png" class="Cerrar-img"></a>
            <div class="profile-container">
                <span></span>
            </div>
        </div>
        <br><br>
        <div class="container">
            
            <div class="square">
                <span>TICKET'S DE ACTIVACION<br><center><img src="img/boleto.png" width="20px" height="20px"></center></span>
                <button class="small-button" data-toggle="modal" data-target="#modal1">Ver TICKET</button>
            </div>
            <div class="square">
                <span>TICKET'S EN DESARROLLO <br><center><img src="img/boleto.png" width="20px" height="20px"></center></span>
                <button class="small-button" data-toggle="modal" data-target="#modal2">Ver TICKET</button>
                
            </div>
            <div class="square">
                <span>TICKET'S YA RESUELTOS<br><center><img src="img/boleto.png" width="20px" height="20px"></center></span>
                <button class="small-button" data-toggle="modal" data-target="#modal3">Ver TICKET</button>
                
            </div>
        </div>

        <!-- Modal 1 -->
        <div class="modal fade" id="modal1" tabindex="-1" role="dialog" aria-labelledby="modal1Label" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal1Label">TICKET DE ACTIVACION</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <?php include 'backend/Directorio/consulta_tickets.php'; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal 2 -->
        <div class="modal fade" id="modal2" tabindex="-1" role="dialog" aria-labelledby="modal2Label" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal2Label">TICKET EN DESARROLLO</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Formulario para el modal 2 -->
                        <?php include 'backend/Directorio/consulta_ticketsDesa.php'; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        
        <!-- Modal 3 -->
        <div class="modal fade" id="modal3" tabindex="-1" role="dialog" aria-labelledby="modal3Label" aria-hidden="true">
            <div class="modal-dialog modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal3Label">TICKETS YA RESUELTOS</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Formulario para el modal 3 -->
                        <?php include 'backend/Directorio/consulta_ticketsResu.php'; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para Nuevo Registro -->
        <div class="modal fade" id="nuevoRegistroModal" tabindex="-1" role="dialog" aria-labelledby="nuevoRegistroModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-container" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="nuevoRegistroModalLabel">Nuevo Registro</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="nuevoRegistroForm" method="post" action="backend/Directorio/insertar_registro.php">
                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" placeholder="Escribe el Nombre completo" class="form-control" id="nombre" name="nombre" required>
                            </div>
                            <div class="form-group">
                                <label for="puesto">Puesto</label>
                                <input type="text" placeholder="Escribe el puesto de trabajo" class="form-control" id="puesto" name="puesto" required>
                            </div>
                            <div class="form-group">
                                <label for="ext">Ext</label>
                                <input type="text" placeholder="Escribe la Extension telefonica" class="form-control" id="ext" name="ext" required>
                            </div>
                            <div class="form-group">
                                <label for="celular">Celular</label>
                                <input type="text" placeholder="Escribe el numero de celular" class="form-control" id="celular" name="celular" required>
                            </div>
                            <div class="form-group">
                                <label for="correo">Correo</label>
                                <input type="email" placeholder="Escribe el Correo Electronico" class="form-control" id="correo" name="correo" required>
                            </div>
                            <div class="form-group">
                                <label for="area">Área</label>
                                <input type="text" placeholder="Escribe el area de trabajo" class="form-control" id="area" name="area" required>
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
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal para Editar Registro -->
        <div class="modal fade" id="editarRegistroModal" tabindex="-1" role="dialog" aria-labelledby="editarRegistroModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-container" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editarRegistroModalLabel">Editar Registro</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editarRegistroForm" method="post" action="backend/Directorio/actualizar_registro.php">
                            <input type="hidden" id="editar-id" name="id">
                            <div class="form-group">
                                <label for="editar-nombre">Nombre</label>
                                <input type="text" class="form-control" id="editar-nombre" name="nombre" required>
                            </div>
                            <div class="form-group">
                                <label for="editar-puesto">Puesto</label>
                                <input type="text" class="form-control" id="editar-puesto" name="puesto" required>
                            </div>
                            <div class="form-group">
                                <label for="editar-ext">Ext</label>
                                <input type="text" class="form-control" id="editar-ext" name="ext" required>
                            </div>
                            <div class="form-group">
                                <label for="editar-celular">Celular</label>
                                <input type="text" class="form-control" id="editar-celular" name="celular" required>
                            </div>
                            <div class="form-group">
                                <label for="editar-correo">Correo</label>
                                <input type="email" class="form-control" id="editar-correo" name="correo" required>
                            </div>
                            <div class="form-group">
                                <label for="editar-area">Área</label>
                                <input type="text" class="form-control" id="editar-area" name="area" required>
                            </div>
                            <div class="form-group">
                                <label for="editar-lugar_estado">Sucursal</label>
                                <select class="form-control" id="editar-lugar_estado" name="lugar_estado" required>
                                        <option>CDMX,MATRIZ</option>
                                        <option>Guadalajara, Jalísco</option>
                                        <option>Mérida, Yucatán</option>
                                        <option>Monterrey, Nuevo León</option>
                                        <option>Querétaro, Querétaro.</option>
                                        <option>TIENDA, UNAM,CDMX</option>
                                    </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <form id="search-form" action="" method="GET">
            <div class="select-container">
                <center><label>Directorio UNIPARTS:</label></center><br>
                Busqueda Por:
                <select id="search-field" name="field">
                    <option value="nombre">Nombre</option>
                    <option value="id">ID</option>
                    <option value="puesto">Puesto</option>
                    <option value="ext">Ext</option>
                    <option value="celular">Celular</option>
                    <option value="correo">Correo</option>
                    <option value="area">Área</option>
                    <option value="lugar_estado">Sucursal</option>
                </select>
                <input placeholder="Buscar" type="search" id="search-input" name="query">
                <button type="button" id="search-button" class="small-button"><img src="img/lupa.png" width="17px" height="17px"> Buscar</button>
                <button type="button" class="small-button" data-toggle="modal" data-target="#nuevoRegistroModal"> <img src="img/registro.png" width="17px" height="17px"> Nuevo Registro</button>
                <button type="button" id="passwordButton" class="small-button" onclick="verificarContrasena()"><img src="img/candado.png" width="17px" height="17px"> Contraseñas de usuarios</button>
                <a href='../src/backend/Directorio/GenerarExcel.php' class='small-button btn-sm'><i>Reporte de tickets</i></a>

                
            </div>
        </form>
        
        <div class="table-container table-responsive">
            <table class="styled-table table-sm table-hover">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell">id</th>
                        <th class="d-none d-sm-table-cell">Nombre</th>
                        <th class="d-none d-sm-table-cell">Puesto</th>
                        <th class="d-none d-sm-table-cell">Ext</th>
                        <th class="d-none d-sm-table-cell">Celular</th>
                        <th class="d-none d-sm-table-cell">Correo</th>
                        <th class="d-none d-sm-table-cell">Área</th>
                        <th class="d-none d-sm-table-cell">Sucursal</th>
                        <th class="d-none d-sm-table-cell"></th>
                        <th class="d-none d-sm-table-cell">Acciones</th>
                    </tr>
                </thead>
                <tbody id="table-body">
                    <!-- Los resultados de la búsqueda se mostrarán aquí -->
                </tbody>
            </table>
        </div>
<!-- Contenedor para el mensaje de éxito -->
    <div id="success-message" class="alert alert-success" style="display:none;"></div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="Js/Directorio/actualizar.js"></script>
    <script src="Js/search.js" defer></script>
    <script src="Js/Directorio/insertar.js"></script>
    <script src="Js/Directorio/eliminar.js"></script>
    <script src="Js/Directorio/actualizar2.js"></script>
    <script src="Js/Directorio/editar.js">  </script>    
    <script src="Js/Directorio/peticionContra.js">  </script>    
    <script src="Js/Directorio/FinalizarTicket.js">  </script>    
    <script src="Js/Directorio/TicketActivo.js">  </script>    
    <script src="Js/Directorio/TicketDesarrollo.js">  </script>    
    
 
    <script>
        $(document).ready(function(){
            // Verificar si el modal está abierto
            $('.modal').on('show.bs.modal', function () {
                if ($('.modal-backdrop').length) {
                    $('.modal-backdrop').remove();
                }
            });

            // Al cerrar el modal, asegurarse de que no quede un backdrop residual
            $('.modal').on('hidden.bs.modal', function () {
                $('body').removeClass('modal-open');
                $('.modal-backdrop').remove();
            });
        });
    </script>
    
</body>
</html>
