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
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="style/css/grafica.css">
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
        <p>Gráficaciones.</p>
        <div class="header-container">
            <a href="login.html"><img src="img/poder1.png" class="Cerrar-img"></a>
        </div>
        
        <!-- Contenedores 2x2 -->
        <div class="grid-container">
            <div class="grid-item">Suma de los proveedores
                <canvas id="graficaProveedores"></canvas>
            </div>

            <div class="grid-item">Precio total de Telcel
                <canvas id="grafica2"></canvas>
            </div>
            
            <div class="grid-item">Telcel y AT&T
                <canvas id="grafica3"></canvas>
            </div>
            
            <div class="grid-item">Pedidos.com
                <canvas id="grafica4"></canvas>
            </div>
        </div>
    </div>

    
    <script>
        fetch('backend/graficas/provee.php')
            .then(response => response.json())
            .then(data => {
                console.log(data); // Verifica que los datos estén correctamente formateados
                
                const ctx = document.getElementById('graficaProveedores').getContext('2d');
                const myChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Proveedor 1', 'Proveedor 2', 'Proveedor 3'],
                        datasets: [{
                            label: 'Suma de precios por proveedor',
                            data: [
                                data['Proveedor 1'], 
                                data['Proveedor 2'], 
                                data['Proveedor 3']
                            ],
                            backgroundColor: [
                                'rgba(75, 192, 192, 0.6)',
                                'rgba(255, 206, 86, 0.6)',
                                'rgba(153, 102, 255, 0.6)'
                            ],
                            borderColor: [
                                'rgba(75, 192, 192, 1)',
                                'rgba(255, 206, 86, 1)',
                                'rgba(153, 102, 255, 1)'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            })
            .catch(error => console.error('Error fetching data:', error));
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Obtener el contexto del canvas donde se dibujará la gráfica
            const ctx2 = document.getElementById('grafica2').getContext('2d');

            // Hacer una solicitud AJAX para obtener los datos desde PHP
            fetch('../src/backend/graficas/telefonia.php')
                .then(response => response.json())
                .then(response => {
                    const data = response.data;
                    const totalPrecio1 = response.total_precio1;

                    // Preparar los datos para la gráfica
                    const labels = data.map(item => item.fecha);
                    const precios = data.map(item => item.total_precio1);

                    // Crear la gráfica con colores más vivos
                    new Chart(ctx2, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Precio por fecha Telcel',
                                data: precios,
                                borderColor: 'rgba(255, 99, 132, 1)', // Rosa vibrante
                                backgroundColor: 'rgba(255, 99, 132, 0.2)', // Relleno suave
                                borderWidth: 3, // Aumenta el grosor de la línea
                                pointBackgroundColor: 'rgba(54, 162, 235, 1)', // Color de los puntos
                                pointBorderColor: '#fff', // Borde de los puntos
                                pointHoverBackgroundColor: '#fff', // Color al pasar sobre los puntos
                                pointHoverBorderColor: 'rgba(54, 162, 235, 1)', // Borde al pasar sobre los puntos
                                fill: true // Relleno debajo de la línea
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: true,
                                    labels: {
                                        color: '#333', // Color del texto de la leyenda
                                        font: {
                                            size: 14 // Tamaño de fuente más grande
                                        }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(0, 0, 0, 0.7)', // Fondo de las tooltips
                                    titleColor: '#fff', // Color del título en las tooltips
                                    bodyColor: '#fff', // Color del cuerpo en las tooltips
                                    borderColor: 'rgba(255, 99, 132, 1)', // Borde de las tooltips
                                    borderWidth: 1 // Ancho del borde
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    grid: {
                                        color: 'rgba(200, 200, 200, 0.2)' // Color de las líneas de la grilla
                                    },
                                    ticks: {
                                        color: '#333' // Color de las etiquetas en el eje X
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: 'rgba(200, 200, 200, 0.2)' // Color de las líneas de la grilla
                                    },
                                    ticks: {
                                        color: '#333' // Color de las etiquetas en el eje Y
                                    }
                                }
                            }
                        }
                    });

                    // Mostrar la suma total de precio1 dentro del contenedor de la gráfica
                    const totalContainer = document.createElement('div');
                    totalContainer.classList.add('total-precio1');
                    totalContainer.innerHTML = `Precio Total: ${totalPrecio1.toFixed(2)}`;

                    const graficaContainer = document.querySelector('.grid-item:nth-child(2)');
                    graficaContainer.appendChild(totalContainer);
                })
                .catch(error => console.error('Error al obtener los datos:', error));
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Obtener el contexto del canvas donde se dibujará la gráfica
            const ctx2 = document.getElementById('grafica3').getContext('2d');  // Asegúrate de usar 'grafica3' como en tu ejemplo

            // Hacer una solicitud AJAX para obtener los datos desde PHP
            fetch('../src/backend/graficas/atytvstelcel.php')
                .then(response => response.json())
                .then(response => {
                    const data = response.data;
                    const totalPrecioATT = response.total_precio_attt;
                    const totalPrecioTelcel = response.total_precio_telcel;

                    // Preparar los datos para la gráfica
                    const labels = data.map(item => item.fecha);
                    const preciosATT = data.map(item => item.total_precio_attt);
                    const preciosTelcel = data.map(item => item.total_precio_telcel);

                    // Crear la gráfica con colores más vivos
                    new Chart(ctx2, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [
                                {
                                    label: 'Precio por fecha AT&T',
                                    data: preciosATT,
                                    borderColor: 'rgba(54, 162, 235, 1)', // Azul vibrante
                                    backgroundColor: 'rgba(54, 162, 235, 0.2)', // Relleno suave
                                    borderWidth: 3,
                                    pointBackgroundColor: 'rgba(54, 162, 235, 1)',
                                    pointBorderColor: '#fff',
                                    pointHoverBackgroundColor: '#fff',
                                    pointHoverBorderColor: 'rgba(54, 162, 235, 1)',
                                    fill: true
                                },
                                {
                                    label: 'Precio por fecha Telcel',
                                    data: preciosTelcel,
                                    borderColor: 'rgba(255, 99, 132, 1)', // Rosa vibrante
                                    backgroundColor: 'rgba(255, 99, 132, 0.2)', // Relleno suave
                                    borderWidth: 3,
                                    pointBackgroundColor: 'rgba(255, 99, 132, 1)',
                                    pointBorderColor: '#fff',
                                    pointHoverBackgroundColor: '#fff',
                                    pointHoverBorderColor: 'rgba(255, 99, 132, 1)',
                                    fill: true
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: true,
                                    labels: {
                                        color: '#333',
                                        font: {
                                            size: 14
                                        }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(0, 0, 0, 0.7)',
                                    titleColor: '#fff',
                                    bodyColor: '#fff',
                                    borderColor: 'rgba(255, 99, 132, 1)',
                                    borderWidth: 1
                                }
                            },
                            scales: {
                                x: {
                                    beginAtZero: true,
                                    grid: {
                                        color: 'rgba(200, 200, 200, 0.2)'
                                    },
                                    ticks: {
                                        color: '#333'
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    grid: {
                                        color: 'rgba(200, 200, 200, 0.2)'
                                    },
                                    ticks: {
                                        color: '#333'
                                    }
                                }
                            }
                        }
                    });

                    // Mostrar la suma total de precio1 dentro del contenedor de la gráfica
                    const totalContainer = document.createElement('div');
                    totalContainer.classList.add('total-precio1');

                    const graficaContainer = document.querySelector('.grid-item:nth-child(2)'); // Asegúrate de que el selector sea correcto
                    graficaContainer.appendChild(totalContainer);
                    
                })
                .catch(error => console.error('Error al obtener los datos:', error));
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Obtener el contexto del canvas donde se dibujará la gráfica
            const ctx2 = document.getElementById('grafica4').getContext('2d');

            // Hacer una solicitud AJAX para obtener los datos desde PHP
            fetch('../src/backend/graficas/impresoras.php')
                .then(response => response.json())
                .then(response => {
                    const data = response.data;
                    const totalPrecio1 = response.total_precio1;

                    // Preparar los datos para la gráfica
                    const labels = data.map(item => item.fecha);
                    const precios = data.map(item => item.total_precio1);

                    // Definir colores diferenciados para cada segmento del gráfico
                    const backgroundColors = [
                        'rgba(33, 150, 243, 0.7)', // Azul
                        'rgba(255, 193, 7, 0.7)', // Amarillo
                        'rgba(76, 175, 80, 0.7)', // Verde
                        'rgba(255, 87, 34, 0.7)', // Rojo
                        'rgba(156, 39, 176, 0.7)', // Morado
                        'rgba(255, 152, 0, 0.7)', // Naranja
                        'rgba(63, 81, 181, 0.7)' // Azul oscuro
                    ];

                    // Crear la gráfica de pastel
                    new Chart(ctx2, {
                        type: 'bar', // Cambiado a gráfico de pastel
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Precio por fecha ',
                                data: precios,
                                backgroundColor: backgroundColors.slice(0, precios.length), // Asegura que los colores se correspondan con la cantidad de datos
                                borderColor: '#fff', // Color blanco para los bordes de los segmentos
                                borderWidth: 2 // Grosor del borde de cada segmento
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: true,
                                    labels: {
                                        color: '#333', // Color del texto de la leyenda
                                        font: {
                                            size: 14 // Tamaño de fuente más grande
                                        }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(0, 0, 0, 0.7)', // Fondo de las tooltips
                                    titleColor: '#fff', // Color del título en las tooltips
                                    bodyColor: '#fff', // Color del cuerpo en las tooltips
                                    borderColor: 'rgba(255, 99, 132, 1)', // Borde de las tooltips
                                    borderWidth: 1 // Ancho del borde
                                }
                            }
                        }
                    });

                    // Mostrar la suma total de precio1 dentro del contenedor de la gráfica
                    const totalContainer = document.createElement('div');
                    totalContainer.classList.add('total-precio1');
                    totalContainer.innerHTML = `Precio Total: ${totalPrecio1.toFixed(2)}`;

                    const graficaContainer = document.querySelector('.grid-item:nth-child(2)');
                    graficaContainer.appendChild(totalContainer);
                })
                .catch(error => console.error('Error al obtener los datos:', error));
        });
    </script>


</body>
</html>
