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
    <link rel="stylesheet" href="style/css/EventosHistorial.css">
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
    <div class="content">
        <h1>Sistema Integral Multi-Inventario.</h1>
        <p>Inventario de Eventos/Historial</p>
        <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>
        
        <div class="select-container">
            <label>Tabla de Eventos:</label><br>
            Busqueda Por:
            <select id="filterType">
                <option value="resp_movimiento">Responsable del Movimiento</option>
                <option value="fechaEvento">Fecha de Evento</option>
                <option value="motivoRazon">Motivo/Razón</option>
                <option value="idanterior">ID anterior</option>
                <option value="nom_equipo">Nombre del Equipo</option>
                <option value="nom_responsable">Nombre del Responsable</option>
                <option value="uso">Uso</option>
                <option value="ubicacion">Ubicación</option>
                <option value="area">Área</option>
                <option value="marca">Marca</option>
                <option value="tipo">Tipo</option>
                <option value="modelo_cpu">Modelo CPU</option>
                <option value="num_serie_cpu">Número de Serie CPU</option>
                <option value="modelo_monitor">Modelo Monitor</option>
                <option value="ip">IP</option>
                <option value="tipo_ip">Tipo de IP</option>
                <option value="observaciones">Observaciones</option>
                <option value="restauracion_disc">Restauración de Disco</option>
                <option value="dominio_uniparts">Dominio Uniparts</option>
                <option value="teclado">Teclado</option>
                <option value="mouse">Mouse</option>
                <option value="asegurado">Asegurado</option>
                <option value="fecha_asegurado">Fecha de Asegurado</option>
                <option value="monto_asegurado">Monto de Asegurado</option>
                <option value="SisOpe">Sistema Operativo</option>
                <option value="ram">RAM</option>
                <option value="discduro">Disco Duro</option>
                <option value="procesador">Procesador</option>
                <option value="NumSerieMonitor">Número de Serie Monitor</option>
                <option value="officeVersion">Versión de Office</option>
                <option value="EnFuncionNB">En Función NoBreak</option>
                <option value="cambioBateria">Cambio de Batería</option>
                <option value="modeloNB">Modelo NoBreak</option>
                <option value="numSerieNB">Número de Serie NoBreak</option>
            </select>
            <input placeholder="Buscar" type="search" id="filterValue">
            <button class="small-button" onclick="filterData()">Buscar</button>
            <button class="small-button">Registro Nuevo</button>
        </div>
        <div class="table-container">
            <table class="styled-table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th><th>Responsable del Movimiento</th><th>Fecha Evento</th><th>Motivo/Razón</th>
                        <th>ID anterior</th><th>Nombre del Equipo</th><th>Nombre del Responsable</th><th>Uso</th>
                        <th>Ubicación</th><th>Área</th><th>Marca</th><th>Tipo</th><th>Modelo CPU</th><th>Número de Serie CPU</th>
                        <th>Modelo Monitor</th><th>IP</th><th>Tipo de IP</th><th>Observaciones</th><th>Restauración de Disco</th>
                        <th>Dominio Uniparts</th><th>Teclado</th><th>Mouse</th><th>Asegurado</th><th>Fecha de Asegurado</th>
                        <th>Monto de Asegurado</th><th>Sistema Operativo</th><th>RAM</th><th>Disco Duro</th><th>Procesador</th>
                        <th>Número de Serie Monitor</th><th>Versión de Office</th><th>En Función NoBreak</th><th>Cambio de Batería</th>
                        <th>Modelo NoBreak</th><th>Número de Serie NoBreak</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    <?php include 'backend/eveHistoria/EventosHistorial2.php';?>
                </tbody>
            </table>
        </div>
    <script src="Js/EvenHistorial/filtro.js"> </script>
    </div>
</body>
</html>
