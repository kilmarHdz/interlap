function borrar_abono_cargosno(numero,id){
    var agree = confirm("Al borrar el Abono No. " + numero +" se actualizará el Saldo de la Cuenta ¿Desea continuar?");
    if (agree){
        window.location="index.php?acc=delete_abono_cargosno&id="+id;
    }else{
        return false ;
    }
}