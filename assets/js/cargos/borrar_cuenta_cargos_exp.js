function borrar_cuenta_de_cargos_exp(numero,id){
    var agree = confirm("¿Seguro desea borrar la Cuenta #" + numero +"? Esto es irreversible y se actualizará inventario.");
    if (agree){
        window.location="index.php?acc=delete_cuenta_pte_exp&id="+id;
    }else{
        return false ;
    }
}