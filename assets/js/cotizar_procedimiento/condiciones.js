function filtro_condiciones(){
    if(document.getElementById('condiciones').checked){
        var con = document.getElementById('condiciones').value;
        var op = document.querySelector('input[name=opcion1]:checked').value;
        if(op == "Cotizacion Habitual de Cirugia"){
            window.location = "index.php?acc=vFormAddCotizacionHabitual";
        }else if(op == "Paquetes de Cirugia Preestablecidos"){
            window.location = "index.php?acc=vFormAddCotizacionPaquete";
        }
    }else{
        alert("Debe de aceptar las condiciones.");
    }
    
}