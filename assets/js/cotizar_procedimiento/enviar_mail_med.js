function enviar_mail_medico(id){
    var agree = confirm("Desea enviar al médico un mail con la Cotizacion Id. # " + id +"?");
    if (agree){
        window.location="index.php?acc=send_mail_med&id="+id;
    }else{
        return false ;
    }
}