function submitNuevoRegistro() {
    const formData = new FormData(document.getElementById("nuevoRegistroForm"));

    fetch('backend/correContra/insertar.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert(data); // Muestra el mensaje de éxito o error
        $('#nuevoRegistroModal').modal('hide'); // Cierra el modal

        // Refresca la página para ver la actualización
        location.reload();
    })
    .catch(error => {
        console.error("Error:", error);
    });
}