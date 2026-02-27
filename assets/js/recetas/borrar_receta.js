function borrar_receta_pte(numero, id){
    var agree = confirm("Seguro desea borrar la receta número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_receta_paciente&id="+id;
    }else{
        return false ;
    }
}

function cambio(divid,buttshow){
    var valor = document.getElementById(buttshow).value;
    
    if(valor == "Ver"){
        document.getElementById(divid).style.display = 'inline';
        document.getElementById(buttshow).value = "Ocultar";
        document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bver\b/,'ocultar');
    }else{
        document.getElementById(divid).style.display = 'none';
        document.getElementById(buttshow).value = "Ver";
        document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bocultar\b/,'ver');
    }
}