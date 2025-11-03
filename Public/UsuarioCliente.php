<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UNIPARTS</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../src/style/css/cliente3.css">
</head>

<body>
    <div class="container my-4">

        <center><h1>Bienvenido al Sistema de Tickets <a href="../index.html"><img src="../src/img/cerrarsesion.png" class="Cerrar-img"></a> </h1> </center><br><br>
        <center> <h5>Sistema Integral Multi-Inventario.</h5> </center>
        <center> <h6>UNIPARTS S.A de C.V</h6><br><br><br><br><br> </center>
        <div class="tickets-container">
            <div class="ticket-box my-4">
                <span>TICKET'S DE ACTIVACION<br><img src="../src/img/boleto.png" width="30px" height="30px"><br></span>
                <button
                    style="background-color: #2c4766;color: #ffffffd6; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer;"
                    class="small-button" data-toggle="modal" data-target="#modal1">Levantar TICKET</button>
            </div>
            <div class="ticket-box">
                <span>TICKET'S EN DESARROLLO <br><img src="../src/img/boleto.png" width="30px" height="30px"><br></span>
                <button
                    style="background-color: #2c4766; color: #ffffffd6; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer;"
                    class="small-button" data-toggle="modal" data-target="#modal2">Ver TICKET</button>

            </div>
            <div class="ticket-box">
                <span>TICKET'S YA RESUELTOS<br><img src="../src/img/boleto.png" width="30px" height="30px"><br></span>
                <button
                    style="background-color: #2c4766; color: #ffffffd6; border: none; padding: 8px 16px; border-radius: 5px; cursor: pointer;"
                    class="small-button" data-toggle="modal" data-target="#modal3">Ver TICKET</button>
            </div>
        </div>
        <center> <button class="btn btn-primary btn-sm" onclick="location.reload();"><i>Actualizar</i> </button> </center>
        <!--VENTA DE ALERTA MODAL -->
        <div class="modal fade" id="alertaModal" tabindex="-1" role="dialog" aria-labelledby="alertaModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title d-flex align-items-center" id="alertaModalLabel">
                            <i class="bi bi-check-circle-fill me-2"></i> Información
                        </h5>
                        <!-- Cambiado de "btn-close" a "close" -->
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <i class="bi bi-check-circle-fill text-success display-4"></i>
                        <p class="mt-3 fs-5" id="alertaModalMensaje"></p>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <!-- Cambiado de "data-bs-dismiss" a "data-dismiss" -->
                        <button type="button" class="btn btn-success" data-dismiss="modal">Aceptar</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal 1 -->
        <div class="modal fade" id="modal1" tabindex="-1" role="dialog" aria-labelledby="modal1Label"
            aria-hidden="true">
            <div class="modal-dialog modal-xxl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modal1Label">TICKET DE ACTIVACION</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <!-- Formulario para insertar datos -->
                        <form id="ticketForm">
                            <div class="form-group">
                                <label for="estado">Estado</label>
                                <select class="form-control" id="estado" name="estado" required>
                                    <option>ACTIVO</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="user">Nombre del Usuario</label>
                                <input type="text" placeholder="Escribe tu nombre completo" class="form-control"
                                    id="user" name="user">
                            </div>
                            <div class="form-group">
                                <label for="descripcion">Descripción del problema</label>
                                <input type="text" placeholder="Describe brevemente tu problema" class="form-control"
                                    id="descripcion" name="descripcion" required>
                            </div>
                            <div class="form-group">
                                <label for="area">Área</label>
                                <select class="form-control" id="area" name="area" required>
                                    <option>Administración y Finanzas</option>
                                    <option>Almacén</option>
                                    <option>Apoyo Aproveedores</option>
                                    <option>Asistentes Sucursal</option>
                                    <option>Asuntos regulatorios y Tecnovigilancia</option>
                                    <option>C.S.G.C</option>
                                    <option>Cadena de suministros</option>
                                    <option>Cobranza</option>
                                    <option>Gerente Ventas</option>
                                    <option>Ventas</option>
                                    <option>Ventas CDMX</option>
                                    <option>Compras</option>
                                    <option>Congreso</option>
                                    <option>Contabilidad</option>
                                    <option>Costos</option>
                                    <option>Dirección</option>
                                    <option>Facturación</option>
                                    <option>Ingeniería de Servicios</option>
                                    <option>Mercadotencia</option>
                                    <option>Recursos Humanos</option>
                                    <option>Servicio al cliente</option>
                                    <option>Soporte Cientifico</option>
                                    <option>Otra Area...</option>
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

                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success">Guardar</button>
                                <button type="button" class="btn btn-primary" data-dismiss="modal">Cerrar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal 2 DESARROLLO-->
        <div class="modal fade" id="modal2" tabindex="-1" role="dialog" aria-labelledby="modal2Label"
            aria-hidden="true">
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
                        <?php include 'databases/consulta_desa.php'; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Modal 3 RESUELTOS-->
        <div class="modal fade" id="modal3" tabindex="-1" role="dialog" aria-labelledby="modal3Label"
            aria-hidden="true">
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
                        <?php include 'databases/consulta_Resul.php'; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>
        <script>
            $(document).ready(function () {
                $('#ticketForm').on('submit', function (e) {
                    e.preventDefault(); // Evita que el formulario se envíe de forma tradicional

                    $.ajax({
                        type: 'POST',
                        url: 'databases/InsertarTicket.php',
                        data: $(this).serialize(),
                        success: function (response) {
                            // Configurar mensaje dinámico
                            $('#alertaModalMensaje').text('El registro se ha enviado exitosamente.');

                            // Mostrar el modal de alerta
                            $('#alertaModal').modal('show');

                            // Limpiar el formulario y cerrar el modal original
                            $('#ticketForm')[0].reset();
                            $('#modal1').modal('hide');
                        },
                        error: function () {
                            // Configurar mensaje dinámico en caso de error
                            $('#alertaModalMensaje').text('Hubo un error al enviar el registro. Inténtalo nuevamente.');

                            // Mostrar el modal de alerta
                            $('#alertaModal').modal('show');
                        }
                    });
                });
            });
        </script>

    </div>
</body>

</html>