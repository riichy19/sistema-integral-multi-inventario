document.addEventListener("DOMContentLoaded", () => {
    const botonesDesarrollar = document.querySelectorAll(".desarrollar-btn");

    botonesDesarrollar.forEach((boton) => {
        boton.addEventListener("click", () => {
            const id = boton.getAttribute("data-id");
            const observacion = document.getElementById(`observacion_${id}`).value.trim(); // Eliminar espacios en blanco

            if (observacion === "") {
                alert("Por favor, escribe una observación antes de continuar.");
                return; // No continuar si la observación está vacía
            }

            // Realizar una petición AJAX para actualizar el estado
            fetch("backend/Directorio/actualizar_estado.php", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded",
                    },
                    body: `id=${id}&nuevo_estado=desarrollo&observacion=${encodeURIComponent(observacion)}`,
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