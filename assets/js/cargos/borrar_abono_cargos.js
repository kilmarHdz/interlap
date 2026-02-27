function borrar_abono_cargos(numero,id){
    var agree = confirm("Al borrar el Abono No. " + numero +" se actualizará el Saldo de la Cuenta ¿Desea continuar?");
    if (agree){
        window.location="index.php?acc=delete_abono_cargos&id="+id;
    }else{
        return false ;
    }
}