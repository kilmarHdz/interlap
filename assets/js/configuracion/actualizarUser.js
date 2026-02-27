function updateuser(form){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/configuracion/actualizarUser.php";
        var id = form.id.value;
        var apellido = form.apellido.value;
        var nombre = form.nombre.value;
        var login = form.login.value;
        var fechanac = form.fechanac.value;
        var npwd = form.npwd.value;
        var rnpwd = form.rnpwd.value;
        var email = form.email.value;
        var email2 = form.email2.value;
        var telefono = form.telefono.value;
        var cel1 = form.cel1.value;
        var cel2 = form.cel2.value;
        var direccion = form.direccion.value;
        var numdoc = form.numdoc.value;
        var nit = form.nit.value;
        var afp = form.afp.value;
        var isss = form.isss.value;
        var rol = form.rol.value;
        var medico_nombre = form.medico_nombre.value;
        var medico_id = form.medico_id.value;
        var limite = form.limite.value;
        var plazo = form.plazo.value;

        var passData = "apellido=" + apellido + "&nombre=" + nombre + "&id=" + id + "&login=" + login + "&fechanac=" + fechanac + "&npwd=" + npwd + "&rnpwd=" + rnpwd + "&email=" + email + "&email2=" + email2 + "&telefono=" + telefono + "&cel1=" + cel1 + "&cel2=" + cel2 + "&direccion=" + direccion + "&numdoc=" + numdoc + "&nit=" + nit + "&afp=" + afp + "&isss=" + isss + "&rol=" + rol + "&medico_nombre=" + medico_nombre + "&medico_id=" + medico_id + "&limite=" + limite + "&plazo=" + plazo + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('moddiv').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('modboton').disabled = false;
                    document.getElementById('modboton').value = "Modificar Usuario";

                    if(XMLHttpRequestObject.responseText == 100){
                        document.getElementById('moddiv').innerHTML = "<div class='mensajeok'><b>Usuario modificado con éxito</b> <a href='index.php?acc=vListadoUsuarios'><b>Volver a Usuarios</b></a></div>";
                        document.getElementById('modboton').disabled = true;
                    }
                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('modboton').disabled = true;
                document.getElementById('modboton').value = "Modificando...";
                document.getElementById('moddiv').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}