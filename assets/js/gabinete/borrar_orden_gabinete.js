function borrar_orden_gabinete(numero,id){
    var agree = confirm("Seguro desea borrar el Estudio de Gabinete número " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_orden_gabinete&ordenid="+id;
    }else{
        return false ;
    }
}

// function cambio_gabs(divid,buttshow){
//     var valor = document.getElementById(buttshow).value;
    
//     if(valor == "Ver"){
//         document.getElementById(divid).style.display = 'inline';
//         document.getElementById(buttshow).value = "Ocultar";
//         document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bver\b/,'ocultar');
//     }else{
//         document.getElementById(divid).style.display = 'none';
//         document.getElementById(buttshow).value = "Ver";
//         document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bocultar\b/,'ver');
//     }
// }
function cambio_gabs(divId) {
    const div = document.getElementById(divId);
    
    if (div) {
        // Toggle visibility
        if (div.style.display === "none") {
            div.style.display = "block";
        } else {
            div.style.display = "none";
        }
    }
}
