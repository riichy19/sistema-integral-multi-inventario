document.addEventListener("DOMContentLoaded", () => {
    const botonesResuelto = document.querySelectorAll(".resuelto-btn");

    botonesResuelto.forEach((boton) => {
        boton.addEventListener("click", () => {
            const id = boton.getAttribute("data-id");
            const observacion = document.getElementById(`observacion_${id}`).value.trim(); // Obtener el texto del textarea

            if (observacion === "") {
                alert("Por favor, escribe una observación antes de continuar.");
                return; // Evitar continuar si el campo observación está vacío
            }

            // Realizar la solicitud AJAX para actualizar el estado
            fetch("backend/Directorio/actualizar_estado.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded",
                    },
                    body: `id=${id}&nuevo_estado=resuelto&observacion=${encodeURIComponent(observacion)}`,
                })
                .then((response) => response.json())
                .then((data) => {
                    if (data.success) {
                        // Refrescar la tabla después de completar la operación
                        setTimeout(() => {
                            location.reload();
                        }, 500);
                    } else {
                        alert("Error al actualizar el ticket");
                    }
                })
                .catch((error) => {
                    console.error("Error:", error);
                });
        });
    });
});