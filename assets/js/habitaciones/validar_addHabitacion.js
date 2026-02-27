document.addEventListener("DOMContentLoaded", function () {
  var add_habitacionForm = document.getElementById("add_habitacion");
  if (add_habitacionForm !== null) {
    add_habitacionForm.addEventListener("submit", function (event) {
      event.preventDefault();

      let numero_habitacion =
        document.getElementById("numero_habitacion").value;
      let ubicacion_habitacion = document.getElementById(
        "ubicacion_habitacion",
      ).value;
      let tiposervicio = document.getElementById("tiposervicio").value;
      if (numero_habitacion == "") {
        document.getElementById("habitaciondiv").innerHTML =
          "<div class='mensajeerror'>Número de Habitación es obligatorio.</div>";
        return;
      }

      if (ubicacion_habitacion == "") {
        document.getElementById("habitaciondiv").innerHTML =
          "<div class='mensajeerror'>Ubicación de Habitación es obligatorio.</div>";
        return;
      }

      if (tiposervicio == "") {
        document.getElementById("habitaciondiv").innerHTML =
          "<div class='mensajeerror'>Tipo de habitación es obligatorio.</div>";
        return;
      }
      this.submit();
    });
  }
});
