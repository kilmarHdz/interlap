function borrar_quirofano(numero,id){
    var agree = confirm("Seguro desea borrar el quirófano con ID " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_quirofano&id="+id;
    }else{
        return false ;
    }
}