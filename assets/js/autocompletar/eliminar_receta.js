function borrar_receta(numero,id){
    var agree = confirm("Seguro desea borrar la Receta Rápida " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_receta&id="+id;
    }else{
        return false ;
    }
}