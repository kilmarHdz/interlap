function validarExisteHx(contadorHx) {
    if(contadorHx < 1) {
        Swal.fire({
            icon: 'error',
            title: 'Debe agregar una historia por primera vez',
            text: '',
            confirmButtonText: 'Aceptar',
            allowOutsideClick: true,
            allowEscapeKey: false,
            allowEnterKey: false,
            stopKeydownPropagation: false,
            showConfirmButton: true,
            html: '',
        });
        return false;
    } else {
        return true;
    }
}