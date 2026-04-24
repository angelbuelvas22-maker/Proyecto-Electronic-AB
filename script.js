document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch('registrar.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        document.getElementById('mensaje').innerHTML = "<p style='color:green;'>¡Registro exitoso!</p>";
        // RESET: Borra los campos del formulario tras el envío
        document.getElementById('contactForm').reset();
    })
    .catch(error => {
        console.error('Error:', error);
    });
});