function dometodo2(){
    if (document.getElementById("metodo").value == "Efectivo"){
        document.getElementById("efectivodiv").style.display = 'inline';
        document.getElementById("chequediv").style.display = 'none';
        document.getElementById("tarjetadiv").style.display = 'none';
    }else{
        if (document.getElementById("metodo").value == "Tarjeta"){
            document.getElementById("tarjetadiv").style.display = 'inline';
            document.getElementById("efectivodiv").style.display = 'none';
            document.getElementById("chequediv").style.display = 'none';
        }else{
            document.getElementById("chequediv").style.display = 'inline';
            document.getElementById("efectivodiv").style.display = 'none';
            document.getElementById("tarjetadiv").style.display = 'none';
        }
    }
}