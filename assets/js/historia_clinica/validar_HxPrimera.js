/* document.addEventListener('DOMContentLoaded', function() {
    let hxPrimeraVezForm = document.getElementById('hxClinica');

    if(hxPrimeraVezForm !== null) {
        hxPrimeraVezForm.addEventListener('submit', function(event) {
            event.preventDefault();

            let consultaPor = document.getElementById('consulta_por').value;
            let pa1a = document.getElementById('pa1a').value;
            let pulso1a = document.getElementById('pulso1a').value;
            let fr1a = document.getElementById('fr1a').value;
            let t1a = document.getElementById('t1a').value;
            let estatura = document.getElementById('estatura').value;
            let peso = document.getElementById('pesoahorita').value;

            if(consultaPor == "") {
                Swal.fire({
                    icon: 'error',
                    title: 'El campo *consulta por* no debe estar vacio',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: true,
                    html: '',
                });
                return;
            }

            function validarNum(valor) {
                const patron = /^[0-9\/]+$/;
                return patron.test(valor);
            }

            if(!validarNum(pa1a)) {
                
            } else {

                if(!pa1a.includes('/')) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error en el formato, el formato correcto es ("xx/xx") o ("xxx/xxx")',
                        text: '',
                        confirmButtonText: 'Aceptar',
                        allowOutsideClick: true,
                        allowEscapeKey: false,
                        allowEnterKey: false,
                        stopKeydownPropagation: false,
                        showConfirmButton: true,
                        html: '',
                    });
                    return;
                } else {
                    let parts = pa1a.split('/');
    
                    let antes = parts[0].substring(0, 3);
                    let despues = parts[1].substring(0, 3);
    
                    if(antes < 0 || antes > 300 || despues < 0 || despues > 300) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error: valores deben ser en el rango de 0 a 300',
                            text: '',
                            confirmButtonText: 'Aceptar',
                            allowOutsideClick: true,
                            allowEscapeKey: false,
                            allowEnterKey: false,
                            stopKeydownPropagation: false,
                            showConfirmButton: true,
                            html: '',
                        });
                        return;
                    }
                }
            }

            if(pulso1a < 0 || pulso1a > 200) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error: valores de pulso deben ser en el rango de 0 a 200',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: true,
                    html: '',
                });
                return;
            }

            if(fr1a < 0 || fr1a > 100) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error: valores de frecuencia respiratoria deben ser en el rango de 0 a 100',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: true,
                    html: '',
                });
                return;
            }
            
            if(t1a < 0 || t1a > 50) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error: valores de temperatura deben ser en el rango de 0 a 50',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: true,
                    html: '',
                });
                return;
            }

            //const expresionRegular = /^[0-9.]+$/;
           const expresionRegular = /^[0-9.]*$/;

            if(!expresionRegular.test(estatura)) {
                console.log(expresionRegular.test(estatura));
                Swal.fire({
                    icon: 'error',
                    title: 'Error: Campo "Estatura" solo acepta números y un punto decimal.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: true,
                    html: '',
                });
                return;
            }

            if(!expresionRegular.test(peso)) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error: Campo "Peso" solo acepta números y un punto decimal.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: true,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: true,
                    html: '',
                });
                return;
            }


            this.submit();
        });
    }
});

 */