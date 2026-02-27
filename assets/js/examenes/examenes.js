function cambio_labs(divId, buttonId) {
    const div = document.getElementById(divId);
    
    if (div.style.display === "none" || div.style.display === "") {
       
        div.style.display = "block";
    } else {
        
        div.style.display = "none";
    }
}

function borrar_orden_lab(numero,id){
    var agree = confirm("Seguro desea borrar la Orden de Laboratorio número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_orden_lab&ordenid="+id;
    }else{
        return false ;
    }
}

function borrar_resultados_lab(numero,id,ordenid,pid){
    var agree = confirm("Seguro desea borrar los Resultados de Laboratorio número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_resultados_lab&id="+id+"&ordenid="+ordenid+"&pid="+pid;
    }else{
        return false ;
    }
}
function borrar_examen_individual(examen,id){
    var agree = confirm("Seguro desea borrar el examen " + examen +"?");
    if (agree){
        window.location="index.php?acc=borrar_examen_individual&ordenid="+id+"&examen="+examen;
    }else{
        return false ;
    }
}

 function imprimir_pdf(){
    //desaparece el boton
    document.getElementById("btnImprimir").style.display='none'
    //se imprime la pagina
    window.print()
    //reaparece el boton
    document.getElementById("btnImprimir").style.display='inline'
}