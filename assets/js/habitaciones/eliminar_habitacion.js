function borrar_habitacion(numero,id){
    var agree = confirm("Seguro desea borrar la habitación con ID " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_habitacion&id="+id;
    }else{
        return false ;
    }
}