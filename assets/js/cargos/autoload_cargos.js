function deshabilitar(){
    var inputs = document.getElementsByTagName("input");

    for (var i = 0; i < inputs.length; i++) {
        if (inputs[i].type === 'button') {
            inputs[i].disabled = true;
        }
    }
}

function contenido_cuenta_exp(id, user){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "controllers/cargos/autoload_cargos.php";
        var estaactiva = document.getElementById('estaactiva').value;

        var passData = "id=" + id + "&user=" + user + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    // PASO A: Insertar el HTML devuelto (Incluye #resumen_final_calculado)
                    document.getElementById('contenido_cuenta_exp').innerHTML = XMLHttpRequestObject.responseText;
                    
                    // -----------------------------------------------------------------
                    // 💡 PASO B: EJECUTAR LA LÓGICA DE COPIADO AQUÍ
                    // -----------------------------------------------------------------
                    
                    const fuente = document.getElementById('resumen_final_calculado');
                    const destino = document.getElementById('resumen_copia_superior');

                    if (fuente && destino) {
                        destino.innerHTML = fuente.innerHTML;
                        console.log("✅ Resumen copiado al div superior después de AJAX.");
                    } else {
                        console.error("❌ Error de copia: #resumen_final_calculado o #resumen_copia_superior no se encontró después de insertar el HTML.");
                    }
                    // -----------------------------------------------------------------

                    if(estaactiva == 'n'){
                        deshabilitar();
                    }

                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('contenido_cuenta_exp').innerHTML = "<img src='../../assets/images/loading.gif'>";
            }
        }

        XMLHttpRequestObject.send(passData);
    }
}