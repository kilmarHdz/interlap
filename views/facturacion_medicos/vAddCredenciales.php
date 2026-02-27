<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>INTERLAP | Agregar Credenciales Médicos</title>
    <link rel="stylesheet" href="./assets/css/general.css">
    <link rel="stylesheet" href="./assets/css/facturacion_medicos/vAdd.css">

</head>

<body>
    <div class="rightdiv2">
        <div class="contenedor">
            <div class="form-title">Agregar Credenciales Médicos</div>
            <div class="action-buttons">
                <a href="index.php?acc=vCredencialesMedicosAPI" class="btn-primary">Regresar</a>
            </div>
            <form action="index.php?acc=AgregarCredencialesMedicos" method="POST" class="form-principal">
                <label for="medico" class="form-label">Médico:</label>
                <input type="text" name="medico" id="medico" class="form-input" required autocomplete="off">
                <input type="hidden" name="medico_login" id="medico_login">
                <div id="resultados_medico"></div>
                <label for="usuario" class="form-label">Usuario:</label>
                <input type="text" name="usuario" id="usuario" class="form-input" required>
                <label for="pwd" class="form-label">Contraseña:</label>
                <input type="password" name="pwd" id="pwd" class="form-input" required>
                <br>
                <button type="submit" class="btn-primary" name="guardarCredencialesMedicos">Guardar</button>
            </form>
        </div>
    </div>
    <script>
        const input = document.getElementById('medico');
        const resultados = document.getElementById('resultados_medico');

        input.addEventListener('input', function() {

            const texto = this.value.trim();
            // console.log('Texto ingresado:', texto);
            // Evitar peticiones vacías
            if (texto.length === 0) {
                resultados.innerHTML = '';
                return;
            }

            // AJAX con fetch
            fetch('./controllers/facturacion_medicos/cBuscar_medico.php?nombre=' + encodeURIComponent(texto))
                .then(res => res.text())
                .then(data => {
                    resultados.innerHTML = data;
                })
                .catch(err => {
                    resultados.innerHTML = '<p>Error al buscar.</p>';
                    console.error(err);
                });
        });
        function seleccionarMedico(medico_id, login, nombre_completo, telefono, cel1, cel2, email, nit) {
            document.getElementById('medico').value = nombre_completo;
            document.getElementById('medico_login').value = login;
            resultados.innerHTML = '';
        }
    </script>
</body>

</html>