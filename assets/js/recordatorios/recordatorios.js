//-----------------------------------------------------------------Enviar SMS al Médico-----------------------------------------------------------------

function enviarmedicosms(form){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/recordatorios/enviarmedicosms.php";
        var celular = form.celularmedicosms.value;
        var empresa = form.empresamedicosms.value;
        var contador = form.contad.value;
        var event_id = form.event_id.value;

        var div = "divmedicosms" + contador;
        var boton = "botonmedicosms" + contador;

        var passData = "celular="+ celular + "&event_id=" + event_id + "&empresa=" + empresa + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById(div).innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById(boton).disabled = false;
                    document.getElementById(boton).value = "SMS MEDICO";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById(div).innerHTML = "<img src='../../interlap/sistema/assets/images/okk.png' border='0'>";
                        document.getElementById(boton).disabled = true;
                        document.getElementById(boton).value = "SMS OK";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById(boton).disabled = true;
                document.getElementById(boton).value = "Enviando...";
                document.getElementById(div).innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------------------------

//----------------------------------------------------------------Enviar Email al Médico----------------------------------------------------------------

function enviarmedicoemail(form){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/recordatorios/enviarmedicoemail.php";
        var correo = form.estemedicoemail.value;
        var contador = form.contad.value;
        var event_id = form.event_id.value;

        var div = "divmedicoemail" + contador;
        var boton = "botonmedicoemail" + contador;


        var passData = "correo="+ correo + "&event_id=" + event_id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById(div).innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById(boton).disabled = false;
                    document.getElementById(boton).value = "EMAIL MEDICO";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById(div).innerHTML = "<img src='../../interlap/sistema/assets/images/okk.png' border='0'>";
                        document.getElementById(boton).disabled = true;
                        document.getElementById(boton).value = "EMAIL OK";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById(boton).disabled = true;
                document.getElementById(boton).value = "Enviando...";
                document.getElementById(div).innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------------------------

//----------------------------------------------------------------Enviar SMS al Paciente----------------------------------------------------------------

function enviarsms2b(form){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/recordatorios/enviarsms2.php";
        var celular = form.celularsms.value;
        var empresa = form.empresasms.value;
        var contador = form.contad.value;
        var event_id = form.event_id.value;

        var div = "divsmsb" + contador;
        var boton = "botonsmsb" + contador;


        var passData = "celular="+ celular + "&event_id=" + event_id + "&empresa=" + empresa + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById(div).innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById(boton).disabled = false;
                    document.getElementById(boton).value = "Enviar";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById(div).innerHTML = "<b>SMS Enviado</b> <img src='../../interlap/sistema/assets/images/okk.png' border='0'>";
                        document.getElementById(boton).disabled = true;
                        document.getElementById(boton).value = "SMS Enviado OK";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById(boton).disabled = true;
                document.getElementById(boton).value = "Enviando...";
                document.getElementById(div).innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------------------------

//---------------------------------------------------------------Enviar Email al Paciente---------------------------------------------------------------

function enviarmailb(form){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/recordatorios/enviaremail.php";
        var correo = form.correocliente.value;
        var contador = form.contad.value;
        var event_id = form.event_id.value;

        var div = "divmailb" + contador;
        var boton = "botonmailb" + contador;


        var passData = "correo="+ correo + "&event_id=" + event_id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById(div).innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById(boton).disabled = false;
                    document.getElementById(boton).value = "Enviar";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById(div).innerHTML = "<b>Email Enviado</b> <img src='../../interlap/sistema/assets/images/okk.png' border='0'>";
                        document.getElementById(boton).disabled = true;
                        document.getElementById(boton).value = "Email Enviado OK";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById(boton).disabled = true;
                document.getElementById(boton).value = "Enviando...";
                document.getElementById(div).innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------------------------

//--------------------------------------------------------------Enviar SMS al Staff Médico--------------------------------------------------------------

function enviarsmsatodos(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/recordatorios/enviarsmsatodos.php";
        var event_id = document.getElementById('event_id').value;

        var passData = "event_id=" + event_id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('divsms').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('botonsms').disabled = false;
                    document.getElementById('botonsms').value = "ENVIAR SMS";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById('divsms').innerHTML = "SMS Enviados <img src='../../interlap/sistema/assets/images/okk.png' border='0'>";
                        document.getElementById('botonsms').disabled = true;
                        document.getElementById('botonsms').value = "SMS ENVIADOS";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('botonsms').disabled = true;
                document.getElementById('botonsms').value = "Enviando...";
                document.getElementById('divsms').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------------------------

//-------------------------------------------------------------Enviar Email al Staff Médico-------------------------------------------------------------

function enviaremailatodos(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/recordatorios/enviaremailatodos.php";
        var event_id = document.getElementById('event_id').value;

        var passData = "event_id=" + event_id + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('divemails').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('botonemails').disabled = false;
                    document.getElementById('botonemails').value = "ENVIAR EMAILS";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById('divemails').innerHTML = "EMAILS Enviados <img src='../../interlap/sistema/assets/images/okk.png' border='0'>";
                        document.getElementById('botonemails').disabled = true;
                        document.getElementById('botonemails').value = "EMAILS ENVIADOS";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('botonemails').disabled = true;
                document.getElementById('botonemails').value = "Enviando...";
                document.getElementById('divemails').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------------------------

//------------------------------------------------------Enviar SMS de Cumpleaños al Staff Médico--------------------------------------------------------

function enviarsmscumplestaff(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/recordatorios/enviarsmscumplestaff.php";

        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('divsms').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('botonsms').disabled = false;
                    document.getElementById('botonsms').value = "ENVIAR SMS";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById('divsms').innerHTML = "SMS Enviados <img src='../../interlap/sistema/assets/images/okk.png' border='0'>";
                        document.getElementById('botonsms').disabled = true;
                        document.getElementById('botonsms').value = "SMS ENVIADOS";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('botonsms').disabled = true;
                document.getElementById('botonsms').value = "Enviando...";
                document.getElementById('divsms').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------------------------

//-----------------------------------------------------Enviar Email de Cumpleaños al Staff Médico-------------------------------------------------------

function enviaremailcumplestaff(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/recordatorios/enviaremailcumplestaff.php";

        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('divemails').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('botonemails').disabled = false;
                    document.getElementById('botonemails').value = "ENVIAR EMAILS";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById('divemails').innerHTML = "EMAILS Enviados <img src='../../interlap/sistema/assets/images/okk.png' border='0'>";
                        document.getElementById('botonemails').disabled = true;
                        document.getElementById('botonemails').value = "EMAILS ENVIADOS";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('botonemails').disabled = true;
                document.getElementById('botonemails').value = "Enviando...";
                document.getElementById('divemails').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------------------------

//--------------------------------------------------------Enviar SMS de Cumpleaños a Pacientes----------------------------------------------------------

function enviarsmscumplepacientes(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/recordatorios/enviarsmscumplepacientes.php";

        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('divsms').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('botonsms').disabled = false;
                    document.getElementById('botonsms').value = "ENVIAR SMS";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById('divsms').innerHTML = "SMS Enviados <img src='../../interlap/sistema/assets/images/okk.png' border='0'>";
                        document.getElementById('botonsms').disabled = true;
                        document.getElementById('botonsms').value = "SMS ENVIADOS";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('botonsms').disabled = true;
                document.getElementById('botonsms').value = "Enviando...";
                document.getElementById('divsms').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------------------------

//-------------------------------------------------------Enviar Email de Cumpleaños a Pacientes---------------------------------------------------------

function enviaremailcumplepacientes(){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "../../interlap/sistema/controllers/recordatorios/enviaremailcumplepacientes.php";

        var passData = "t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('divemails').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('botonemails').disabled = false;
                    document.getElementById('botonemails').value = "ENVIAR EMAILS";

                    if(XMLHttpRequestObject.responseText == 1){
                        document.getElementById('divemails').innerHTML = "EMAILS Enviados <img src='../../interlap/sistema/assets/images/okk.png' border='0'>";
                        document.getElementById('botonemails').disabled = true;
                        document.getElementById('botonemails').value = "EMAILS ENVIADOS";
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('botonemails').disabled = true;
                document.getElementById('botonemails').value = "Enviando...";
                document.getElementById('divemails').innerHTML = "<img src='../../interlap/sistema/assets/images/loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------------------------