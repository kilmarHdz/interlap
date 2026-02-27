function borrar_especialidad(numero,id){
    var agree = confirm("Seguro desea borrar la especialidad " + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_especialidad&id="+id;
    }else{
        return false ;
    }
}