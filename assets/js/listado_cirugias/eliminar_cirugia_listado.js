function borrar_cirugia_listado(numero,id){
    var agree = confirm("Seguro desea borrar la cirugía " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_cirugia_lista&id="+id;
    }else{
        return false ;
    }
}