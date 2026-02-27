function submitForm(event) {
    event.preventDefault(); // Evitar el envío del formulario por defecto

        // Obtener los valores del formulario
        var form = document.forms.frmLogin;
        var formData = new FormData(form);

        // Realizar el envío de datos mediante una petición AJAX o como prefieras
        // Aquí puedes utilizar la biblioteca jQuery o el objeto XMLHttpRequest de JavaScript puro

        // Ejemplo con jQuery
        $.ajax({
            url: '../controllers/cLogin.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // Manejar la respuesta del servidor
                console.log(response);
            }
        });
}