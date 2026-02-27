function add_med_in_mod(codigo,tipo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/add_med_in_mod.php";

        var cantidad1 = document.getElementById('cantidad1').value;

        var id = document.getElementById('id_detalles_cirugia').value;



        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad1=" + cantidad1 + "&id=" + id + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    eval(XMLHttpRequestObject.responseText);

                    showticketactual_meds();

                    document.getElementById('inputString1').value = '';

                    document.getElementById('cantidad1').value = '1';



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{



            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function add_ins_in_mod(codigo,tipo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/add_ins_in_mod.php";

        var cantidad2 = document.getElementById('cantidad2').value;

        var id = document.getElementById('id_detalles_cirugia').value;



        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad2=" + cantidad2 + "&id=" + id + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    eval(XMLHttpRequestObject.responseText);

                    showticketactual_ins();

                    document.getElementById('inputString2').value = '';

                    document.getElementById('cantidad2').value = '1';



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;



                }

            }else{



            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function add_equi_in_mod(codigo,tipo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/add_equi_in_mod.php";

        var cantidad3 = document.getElementById('cantidad3').value;

        var id = document.getElementById('id_detalles_cirugia').value;



        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad3=" + cantidad3 + "&id=" + id + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    eval(XMLHttpRequestObject.responseText);

                    showticketactual_equi();

                    document.getElementById('inputString3').value = '';

                    document.getElementById('cantidad3').value = '1';



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{



            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function add_ser_in_mod(codigo,tipo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/add_ser_in_mod.php";

        var cantidad4 = document.getElementById('cantidad4').value;

        var id = document.getElementById('id_detalles_cirugia').value;



        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad4=" + cantidad4 + "&id=" + id + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    eval(XMLHttpRequestObject.responseText);

                    showticketactual_ser();

                    document.getElementById('inputString4').value = '';

                    document.getElementById('cantidad4').value = '1';



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{



            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function add_exa_in_mod(codigo,tipo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/add_exa_in_mod.php";

        var cantidad5 = document.getElementById('cantidad5').value;

        var id = document.getElementById('id_detalles_cirugia').value;



        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad5=" + cantidad5 + "&id=" + id + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    eval(XMLHttpRequestObject.responseText);

                    showticketactual_exa();

                    document.getElementById('inputString5').value = '';

                    document.getElementById('cantidad5').value = '1';



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{



            }

        }

        XMLHttpRequestObject.send(passData);

    }

}



function add_ali_in_mod(codigo,tipo){

    var XMLHttpRequestObject = false;

    if (window.XMLHttpRequest) {

        XMLHttpRequestObject = new XMLHttpRequest();

    } else if (window.ActiveXObject) {

        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");

    }

    if(XMLHttpRequestObject) {

        var url = "controllers/cirugias/add_ali_in_mod.php";

        var cantidad6= document.getElementById('cantidad6').value;

        var id = document.getElementById('id_detalles_cirugia').value;



        var passData = "codigo=" + codigo + "&tipo=" + tipo + "&cantidad6=" + cantidad6 + "&id=" + id + "&t=" + new Date().getTime();

        XMLHttpRequestObject.open("POST", url);

        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");

        XMLHttpRequestObject.onreadystatechange = function()

        {

            if (XMLHttpRequestObject.readyState == 4) {

                if (XMLHttpRequestObject.status == 200){

                    eval(XMLHttpRequestObject.responseText);

                    showticketactual_ali();

                    document.getElementById('inputString6').value = '';

                    document.getElementById('cantidad6').value = '1';



                    delete XMLHttpRequestObject;

                    XMLHttpRequestObject = null;

                }

            }else{



            }

        }

        XMLHttpRequestObject.send(passData);

    }

}