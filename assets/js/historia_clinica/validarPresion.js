document.addEventListener('DOMContentLoaded', function () {
    var pa1a = document.getElementById('pa1a');
    if (pa1a) {
        pa1a.addEventListener('input', formatInput);
        var centeredValue = '       /'; // Valor inicial con la pleca centrada


        formatInput({ target: pa1a });
        /* pa1a.addEventListener('click', function() {
            pa1a.value = "";
        }); */
    }
});



function formatInput(event) {
    var input = event.target;

    // Eliminar cualquier caracter que no sea la pleca o números
    input.value = input.value.replace(/[^0-9/]/g, '');

    // Asegurarse de que haya como máximo 3 dígitos antes y después de la pleca
    var parts = input.value.split('/');
    if (parts.length === 2) {
        var beforeSlash = parts[0].substring(0, 3);
        var afterSlash = parts[1].substring(0, 3);
        /* console.log(beforeSlash);
        console.log(afterSlash); */
        input.value = beforeSlash + '/' + afterSlash;
    } else if (parts.length === 1 && input.value.length > 1) {
        // Si se ingresa solo la pleca, asegurarse de que haya un espacio vacío antes de la pleca
        //input.value = input.value.substring(1) + '/';
        input.value = parts[0].substring(0, 2) + '/';
        input.setSelectionRange(2, 2);
    }

    // Mostrar el formato de fondo cuando el usuario borra el contenido
    if (input.value === "") {
        document.querySelector(".input-format").style.opacity = 1;
    } else {
        document.querySelector(".input-format").style.opacity = 0;
    }
}


/* function formatInput(event) {
    var input = event.target;
    var limpiarInput = input.value.replace(/\D/g, ''); // Eliminar caracteres no numéricos

    if (limpiarInput.length >= 3) {
        // Asegurarse de que haya al menos 3 dígitos después de la pleca
        input.value = limpiarInput.substring(0, 3) + '/' + limpiarInput.substring(3);
    } else if (limpiarInput.length > 0) {
        // Si hay menos de 3 dígitos después de la pleca, mantenerlos
        input.value = limpiarInput + '/';
    } else {
        // Si no hay dígitos, permitir la pleca sin números
        input.value = '';
    }
} */