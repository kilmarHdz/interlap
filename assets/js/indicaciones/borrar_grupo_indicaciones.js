function borrar_grupo_indicaciones_medicas(numero,id){
    var agree = confirm("¿Seguro desea borrar el Grupo de Indicaciones #" + numero +"?");
    if (agree){
        window.location="index.php?acc=delete_grupo_indicaciones_medicas&id="+id;
    }else{
        return false ;
    }
}