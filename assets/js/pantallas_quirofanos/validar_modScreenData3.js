document.addEventListener('DOMContentLoaded', function() {
    var mod_datos_cirugia_pantalla3Form = document.getElementById('mod_datos_cirugia_pantalla3');
    if (mod_datos_cirugia_pantalla3Form !== null) {
        mod_datos_cirugia_pantalla3Form.addEventListener('submit', function(event) {
            event.preventDefault();
        
            let edad = document.getElementById('edad').value;
            let estatura = document.getElementById('estatura').value;
            let peso = document.getElementById('peso').value;
            let inicioanestesia = document.getElementById('desde1').value;
            let finalanestesia = document.getElementById('hasta1').value;
            let iniciocirugia = document.getElementById('desde').value;
            let finalcirugia = document.getElementById('hasta').value;
            let compresas = document.getElementById('compresas').value;
            let compresaspaciente = document.getElementById('compresaspaciente').value;
            let torundas = document.getElementById('torundas').value;
            let torundaspaciente = document.getElementById('torundaspaciente').value;
            let gasas = document.getElementById('gasas').value;
            let gasaspaciente = document.getElementById('gasaspaciente').value;
            let mechas = document.getElementById('mechas').value;
            let mechaspaciente = document.getElementById('mechaspaciente').value;
            let agujas = document.getElementById('agujas').value;
            let agujaspaciente = document.getElementById('agujaspaciente').value;

            if(isNaN(edad)){
                apprise("Edad tiene que ser cantidad numérica");
                return;
            }

            if(isNaN(estatura)){
                apprise("Estatura tiene que ser cantidad numérica");
                return;
            }

            if(isNaN(peso)){
                apprise("Peso tiene que ser cantidad numérica");
                return;
            }

            if(inicioanestesia == "" && finalanestesia != ""){
                apprise("No puede ingresar Hora Final de Anestesia sin establecer Hora de Inicio");
                return;
            }

            if(iniciocirugia == "" && finalcirugia != ""){
                apprise("No puede ingresar Hora Final de Cirugía sin establecer Hora de Inicio");
                return;
            }

            if(inicioanestesia != '' && finalanestesia != ''){
                if(finalanestesia < inicioanestesia){
                    apprise("Hora Final de Anestesia no puede ser anterior a Hora de Inicio de Anestesia");
                    return;
                }
            }

            if(iniciocirugia != '' && finalcirugia != ''){
                if(finalcirugia < iniciocirugia){
                    apprise("Hora Final de Cirugía no puede ser anterior a Hora de Inicio de Cirugía");
                    return;
                }
            }

            if(isNaN(compresas) || isNaN(compresaspaciente) || isNaN(torundas) || isNaN(torundaspaciente) || isNaN(gasas) || isNaN(gasaspaciente) || isNaN(mechas) || isNaN(mechaspaciente) || isNaN(agujas) || isNaN(agujaspaciente)){
                apprise("El Conteo de Campos admite sólo cantidades numéricas");
                return;
            }

            let compresasnum = parseInt(compresas);
            let compresaspacientenum = parseInt(compresaspaciente);
            if(compresas != "" && compresaspaciente != ""){
                if(compresasnum < compresaspacientenum){
                    apprise("ERROR: Hay más COMPRESAS dentro del paciente que en total");
                    return;
                }
            }

            let torundasnum = parseInt(torundas);
            let torundaspacientenum = parseInt(torundaspaciente);
            if(torundas != "" && torundaspaciente != ""){
                if(torundasnum < torundaspacientenum){
                    apprise("ERROR: Hay más TORUNDAS dentro del paciente que en total");
                    return;
                }
            }

            let gasasnum = parseInt(gasas);
            let gasaspacientenum = parseInt(gasaspaciente);
            if(gasas != "" && gasaspaciente != ""){
                if(gasasnum < gasaspacientenum){
                    apprise("ERROR: Hay más GASAS dentro del paciente que en total");
                    return;
                }
            }

            let mechasnum = parseInt(mechas);
            let mechaspacientenum = parseInt(mechaspaciente);
            if(mechas != "" && mechaspaciente != ""){
                if(mechasnum < mechaspacientenum){
                    apprise("ERROR: Hay más MECHAS dentro del paciente que en total");
                    return;
                }
            }

            let agujasnum = parseInt(agujas);
            let agujaspacientenum = parseInt(agujaspaciente);
            if(agujas != "" && agujaspaciente != ""){
                if(agujasnum < agujaspacientenum){
                    apprise("ERROR: Hay más AGUJAS dentro del paciente que en total");
                    return;
                }
            }
        
            this.submit();
        });
    }
});