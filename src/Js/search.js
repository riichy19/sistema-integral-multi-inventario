document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('search-form');
    const searchButton = document.getElementById('search-button');
    const tableBody = document.getElementById('table-body');

    // Función para cargar todos los registros backend/Directorio/Directorio2.php
    function loadAllRecords() {
        fetch('../src/backend/Directorio/Directorio2.php')
            .then(response => response.text())
            .then(data => {
                tableBody.innerHTML = data;
            })
            .catch(error => console.error('Error:', error));
    }

    // Cargar todos los registros al cargar la página
    loadAllRecords();

    searchButton.addEventListener('click', function() {
        const searchField = document.getElementById('search-field').value;
        const searchInput = document.getElementById('search-input').value;

        fetch(`../src/backend/Directorio/Directorio2.php?field=${searchField}&query=${encodeURIComponent(searchInput)}`)
            .then(response => response.text())
            .then(data => {
                tableBody.innerHTML = data;
            })
            .catch(error => console.error('Error:', error));
    });
});
