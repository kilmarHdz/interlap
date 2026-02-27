function borrar_cotizacion(id){
    var agree = confirm("Seguro desea borrar la Cotizacion Id. # " + id +"?");
    if (agree){
        window.location="index.php?acc=delete_cotizacion&id="+id;
    }else{
        return false ;
    }
}