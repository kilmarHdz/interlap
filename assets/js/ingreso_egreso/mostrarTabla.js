function cambio(divid,buttshow) {

    var valor = document.getElementById(buttshow).value;
    
    if(valor == "Ver") {
        document.getElementById(divid).style.display = 'inline';
        document.getElementById(buttshow).value = "Ocultar";
        document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bver\b/,'ocultar');
    
    
    } else {
        document.getElementById(divid).style.display = 'none';
        document.getElementById(buttshow).value = "Ver";
        document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bocultar\b/,'ver');
    }
}

function borrar(numero,id) {
    var agree = confirm("Seguro desea borrar la hoja número " + numero +"?");
    if(agree) {
        window.location="del.php?id="+id;
    } else {
        return false ;
    }
}