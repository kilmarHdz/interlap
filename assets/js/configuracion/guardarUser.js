function saveuser(form){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
    XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/configuracion/guardarUser.php";
        var nombre = form.nombre.value;
        var apellido = form.apellido.value;
        var login = form.login.value;
        var pwd = form.pwd.value;
        var rpwd = form.rpwd.value;
        var email = form.email.value;
        var rol = form.rol.value;
        var fechanac = form.fechanac.value;
        var email2 = form.email2.value;
        var telefono = form.telefono.value;
        var cel1 = form.cel1.value;
        var cel2 = form.cel2.value;
        var direccion = form.direccion.value;
        var departamento = form.departamento.value;
        var municipio = form.municipio.value;
        var pais = form.pais.value;
        var numdoc = form.numdoc.value;
        var nit = form.nit.value;
        var afp = form.afp.value;
        var isss = form.isss.value;
        var salario = form.salario.value;
        var descuentos = form.descuentos.value;
        var vacaciones = form.vacaciones.value;
        var medico_nombre = form.medico_nombre.value;
        var medico_id = form.medico_id.value;
        var limite = form.limite.value;
        var plazo = form.plazo.value;

        var passData = "nombre=" + nombre + "&apellido=" + apellido + "&login=" + login + "&pwd=" + pwd + "&rpwd=" + rpwd + "&email=" + email + "&rol=" + rol + "&fechanac=" + fechanac + "&email2=" + email2 + "&telefono=" + telefono + "&cel1=" + cel1 + "&direccion=" + direccion + "&departamento=" + departamento + "&municipio=" + municipio + "&pais=" + pais + "&numdoc=" + numdoc + "&nit=" + nit + "&afp=" + afp + "&isss=" + isss + "&salario=" + salario + "&cel2=" + cel2 + "&descuentos=" + descuentos + "&vacaciones=" + vacaciones + "&medico_nombre=" + medico_nombre + "&medico_id=" + medico_id + "&limite=" + limite + "&plazo=" + plazo + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('result').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('reg').disabled = false;
                    document.getElementById('reg').value = "Registrar Usuario";

                    if(XMLHttpRequestObject.responseText == 100){
                        document.getElementById('result').innerHTML = "<div class='mensajeok'><b>Usuario agregado con éxito</b> <a href='index.php?acc=vFormAddUsuario'><b>Agregar otro Usuario</b></a></div>";
                        document.getElementById('reg').disabled = true;
                    }
                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('reg').disabled = true;
                document.getElementById('reg').value = "Agregando...";
                document.getElementById('result').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}