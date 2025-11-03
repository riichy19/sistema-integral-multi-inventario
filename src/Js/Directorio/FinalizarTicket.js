document.addEventListener("DOMContentLoaded", () => {
    const botonesFinalizar = document.querySelectorAll(".finalizar-btn");

    botonesFinalizar.forEach((boton) => {
        boton.addEventListener("click", () => {
            const id = boton.getAttribute("data-id");

            // Realizar una petición AJAX para actualizar el estado
            fetch("backend/Directorio/actualizar_estado.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded",
                    },
                    body: `id=${id}&nuevo_estado=Terminado`,
                })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success) {
                        // Refrescar la tabla después de completar la operación
                        setTimeout(() => {
                            location.reload();
                        }, 500);
                    } else {
                        alert("Error al finalizar el ticket");
                    }
                })
                .catch((error) => {
                    console.error("Error:", error);
                });
        });
    });
});