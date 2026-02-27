function borrar_ubicacion_hab(numero,id){
    var agree = confirm("Seguro desea borrar la ubicación con ID " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_ubicacion_hab&id="+id;
    }else{
        return false ;
    }
}