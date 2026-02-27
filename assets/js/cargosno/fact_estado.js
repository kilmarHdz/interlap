function modestaddfact(form){
    var XMLHttpRequestObject = false;
    if (window.XMLHttpRequest) {
        XMLHttpRequestObject = new XMLHttpRequest();
    } else if (window.ActiveXObject) {
        XMLHttpRequestObject = new ActiveXObject("Microsoft.XMLHttp");
    }
    if(XMLHttpRequestObject) {
        var url = "./controllers/cargosno/fact_estado2.php";
        var id = document.getElementById('id').value;
        var pid = document.getElementById('pid').value;
        var activo = "n";
        var seguro_medico = document.getElementById('seguro_medico').value;
        var deducible = document.getElementById('deducible').value;
        var tipofactura = document.getElementById('tipofactura').value;
        var nombre_cliente = document.getElementById('nombre_cliente').value;
        var porcentajeaseguradora = document.getElementById('porcentajeaseguradora').value;
        var fact_fraccion = document.getElementById('fact_fraccion').value;
        var tipo_fraccion = document.getElementById('tipo_fraccion').value;

        var nombre_cliente1 = document.getElementById('nombre_cliente1').value;
        if(document.getElementById('a1').checked){
            var a1= document.getElementById('a1').value;
        }else{
            var a1 = "";
        }
            
        if(document.getElementById('a2').checked){
            var a2= document.getElementById('a2').value;
        }else{
            var a2 = "";
        }
            
        if(document.getElementById('a3').checked){
            var a3= document.getElementById('a3').value;
        }else{
            var a3 = "";
        }
            
        if(document.getElementById('a4').checked){
            var a4= document.getElementById('a4').value;
        }else{
            var a4 = "";
        }
        
        if(document.getElementById('a5').checked){
            var a5= document.getElementById('a5').value;
        }else{
            var a5 = "";
        }

        if(document.getElementById('a6').checked){
            var a6= document.getElementById('a6').value;
        }else{
            var a6 = "";
        }

        var nombre_cliente2 = document.getElementById('nombre_cliente2').value;
        if(document.getElementById('b1').checked){
            var b1= document.getElementById('b1').value;
        }else{
            var b1 = "";
        }
            
        if(document.getElementById('b2').checked){
            var b2= document.getElementById('b2').value;
        }else{
            var b2 = "";
        }
            
        if(document.getElementById('b3').checked){
            var b3= document.getElementById('b3').value;
        }else{
            var b3 = "";
        }
            
        if(document.getElementById('b4').checked){
            var b4= document.getElementById('b4').value;
        }else{
            var b4 = "";
        }
        
        if(document.getElementById('b5').checked){
            var b5= document.getElementById('b5').value;
        }else{
            var b5 = "";
        }

        if(document.getElementById('b6').checked){
            var b6= document.getElementById('b6').value;
        }else{
            var b6 = "";
        }

        var nombre_cliente3 = document.getElementById('nombre_cliente3').value;
        if(document.getElementById('c1').checked){
            var c1= document.getElementById('c1').value;
        }else{
            var c1 = "";
        }
            
        if(document.getElementById('c2').checked){
            var c2= document.getElementById('c2').value;
        }else{
            var c2 = "";
        }
            
        if(document.getElementById('c3').checked){
            var c3= document.getElementById('c3').value;
        }else{
            var c3 = "";
        }
            
        if(document.getElementById('c4').checked){
            var c4= document.getElementById('c4').value;
        }else{
            var c4 = "";
        }
        
        if(document.getElementById('c5').checked){
            var c5= document.getElementById('c5').value;
        }else{
            var c5 = "";
        }

        if(document.getElementById('c6').checked){
            var c6= document.getElementById('c6').value;
        }else{
            var c6 = "";
        }

        var nombre_cliente4 = document.getElementById('nombre_cliente4').value;
        if(document.getElementById('d1').checked){
            var d1= document.getElementById('d1').value;
        }else{
            var d1 = "";
        }
            
        if(document.getElementById('d2').checked){
            var d2= document.getElementById('d2').value;
        }else{
            var d2 = "";
        }
            
        if(document.getElementById('d3').checked){
            var d3= document.getElementById('d3').value;
        }else{
            var d3 = "";
        }
            
        if(document.getElementById('d4').checked){
            var d4= document.getElementById('d4').value;
        }else{
            var d4 = "";
        }
        
        if(document.getElementById('d5').checked){
            var d5= document.getElementById('d5').value;
        }else{
            var d5 = "";
        }

        if(document.getElementById('d6').checked){
            var d6= document.getElementById('d6').value;
        }else{
            var d6 = "";
        }

        var nombre_cliente5 = document.getElementById('nombre_cliente5').value;
        if(document.getElementById('e1').checked){
            var e1= document.getElementById('e1').value;
        }else{
            var e1 = "";
        }
            
        if(document.getElementById('e2').checked){
            var e2= document.getElementById('e2').value;
        }else{
            var e2 = "";
        }
            
        if(document.getElementById('e3').checked){
            var e3= document.getElementById('e3').value;
        }else{
            var e3 = "";
        }
            
        if(document.getElementById('e4').checked){
            var e4= document.getElementById('e4').value;
        }else{
            var e4 = "";
        }
        
        if(document.getElementById('e5').checked){
            var e5= document.getElementById('e5').value;
        }else{
            var e5 = "";
        }

        if(document.getElementById('e6').checked){
            var e6= document.getElementById('e6').value;
        }else{
            var e6 = "";
        }

        var nombre_cliente6 = document.getElementById('nombre_cliente6').value;
        if(document.getElementById('f1').checked){
            var f1= document.getElementById('f1').value;
        }else{
            var f1 = "";
        }
            
        if(document.getElementById('f2').checked){
            var f2= document.getElementById('f2').value;
        }else{
            var f2 = "";
        }
            
        if(document.getElementById('f3').checked){
            var f3= document.getElementById('f3').value;
        }else{
            var f3 = "";
        }
            
        if(document.getElementById('f4').checked){
            var f4= document.getElementById('f4').value;
        }else{
            var f4 = "";
        }
        
        if(document.getElementById('f5').checked){
            var f5= document.getElementById('f5').value;
        }else{
            var f5 = "";
        }

        if(document.getElementById('f6').checked){
            var f6= document.getElementById('f6').value;
        }else{
            var f6 = "";
        }

        if(document.getElementById('pte_factura_cargo').checked){
            var pte_factura_cargo = document.getElementById('pte_factura_cargo').value;
        }else{
            var pte_factura_cargo = "";
        }

        if(document.getElementById('p1').checked){
            var p1= document.getElementById('p1').value;
        }else{
            var p1 = "";
        }
            
        if(document.getElementById('p2').checked){
            var p2= document.getElementById('p2').value;
        }else{
            var p2 = "";
        }
            
        if(document.getElementById('p3').checked){
            var p3= document.getElementById('p3').value;
        }else{
            var p3 = "";
        }
            
        if(document.getElementById('p4').checked){
            var p4= document.getElementById('p4').value;
        }else{
            var p4 = "";
        }
        
        if(document.getElementById('p5').checked){
            var p5= document.getElementById('p5').value;
        }else{
            var p5 = "";
        }

        if(document.getElementById('p6').checked){
            var p6= document.getElementById('p6').value;
        }else{
            var p6 = "";
        }

        if(document.getElementById('pte_factura').checked){
            var pte_factura = document.getElementById('pte_factura').value;
        }else{
            var pte_factura = "";
        }   

        var nombre_cliente7 = document.getElementById('nombre_cliente7').value;
        var nombre_cliente8 = document.getElementById('nombre_cliente8').value;
        var nombre_cliente9 = document.getElementById('nombre_cliente9').value;
        var nombre_cliente10 = document.getElementById('nombre_cliente10').value;

        var por_cliente1 = document.getElementById('por_cliente1').value;
        var por_cliente2 = document.getElementById('por_cliente2').value;
        var por_cliente3 = document.getElementById('por_cliente3').value;
        var por_cliente4 = document.getElementById('por_cliente4').value;

        var por_paciente = document.getElementById('por_paciente').value;


        var passData = "id=" + id + "&pid=" + pid + "&activo=" + activo + "&seguro_medico="+ seguro_medico + "&deducible=" + deducible + "&tipofactura=" + tipofactura + "&nombre_cliente=" + nombre_cliente + "&porcentajeaseguradora=" + porcentajeaseguradora + "&nombre_cliente1=" + nombre_cliente1 + "&nombre_cliente2=" + nombre_cliente2 + "&nombre_cliente3=" + nombre_cliente3 + "&nombre_cliente4=" + nombre_cliente4 + "&nombre_cliente5=" + nombre_cliente5 + "&nombre_cliente6=" + nombre_cliente6 + "&a1=" + a1 + "&a2=" + a2 + "&a3=" + a3 + "&a4=" + a4 + "&a5=" + a5 + "&a6=" + a6 + "&b1=" + b1 + "&b2=" + b2 + "&b3=" + b3 + "&b4=" + b4 + "&b5=" + b5 + "&b6=" + b6 + "&c1=" + c1 + "&c2=" + c2 + "&c3=" + c3 + "&c4=" + c4 + "&c5=" + c5 + "&c6=" + c6 + "&d1=" + d1 + "&d2=" + d2 + "&d3=" + d3 + "&d4=" + d4 + "&d5=" + d5 + "&d6=" + d6 + "&e1=" + e1 + "&e2=" + e2 + "&e3=" + e3 + "&e4=" + e4 + "&e5=" + e5 + "&e6=" + e6 + "&f1=" + f1 + "&f2=" + f2 + "&f3=" + f3 + "&f4=" + f4 + "&f5=" + f5 + "&f6=" + f6 + "&fact_fraccion=" + fact_fraccion + "&tipo_fraccion=" + tipo_fraccion + "&nombre_cliente7=" + nombre_cliente7 + "&nombre_cliente8=" + nombre_cliente8 + "&nombre_cliente9=" + nombre_cliente9 + "&nombre_cliente10=" + nombre_cliente10 + "&por_cliente1=" + por_cliente1 + "&por_cliente2=" + por_cliente2 + "&por_cliente3=" + por_cliente3 + "&por_cliente4=" + por_cliente4 + "&pte_factura=" + pte_factura + "&por_paciente=" + por_paciente + "&pte_factura_cargo=" + pte_factura_cargo + "&p1=" + p1 + "&p2=" + p2 + "&p3=" + p3 + "&p4=" + p4 + "&p5=" + p5 + "&p6=" + p6 + "&t=" + new Date().getTime();
        XMLHttpRequestObject.open("POST", url);
        XMLHttpRequestObject.setRequestHeader("Content-Type","application/x-www-form-urlencoded");
        XMLHttpRequestObject.onreadystatechange = function()
        {
            if (XMLHttpRequestObject.readyState == 4) {
                if (XMLHttpRequestObject.status == 200){
                    document.getElementById('montodiv').innerHTML = XMLHttpRequestObject.responseText;
                    document.getElementById('botongen').disabled = false;
                    document.getElementById('botongen').value = "Modificar y Crear Factura";

                    if(XMLHttpRequestObject.responseText == 1){
                        top.location.replace('index.php?acc=vCargosNo&pid=' + pid);
                    }

                    delete XMLHttpRequestObject;
                    XMLHttpRequestObject = null;
                }
            }else{
                document.getElementById('botongen').disabled = true;
                document.getElementById('botongen').value = "Procesando...";
                document.getElementById('montodiv').innerHTML = "<img src='loading.gif'>";
            }
        }
        XMLHttpRequestObject.send(passData);
    }
}

//------------------------------------------------------------------------------------------------------------------------------------

function doseguro(){
    if (document.getElementById("seguro_medico").value == "Si"){
        document.getElementById("divseguro").style.display = 'inline';
        document.getElementById("select_fac_fraccionada").style.display = 'none';
    }else{
        document.getElementById("divseguro").style.display = 'none';
        document.getElementById("select_fac_fraccionada").style.display = 'inline';
    }   
}

//------------------------------------------------------------------------------------------------------------------------------------

function dofraccion(){
    if (document.getElementById("fact_fraccion").value == "Si"){
        document.getElementById("divtipofrac").style.display = 'inline';
        document.getElementById("divseguromed").style.display = 'none';
    }else{
        document.getElementById("divtipofrac").style.display = 'none';
        document.getElementById("divseguromed").style.display = 'inline';
    }   
}

//------------------------------------------------------------------------------------------------------------------------------------

function dotipofraccion(){
    if (document.getElementById("tipo_fraccion").value == "Tipo de Cargo"){
        document.getElementById("divcargo").style.display = 'inline';
        document.getElementById("divporcentaje").style.display = 'none';
    }else if(document.getElementById("tipo_fraccion").value == "Porcentajes"){
        document.getElementById("divcargo").style.display = 'none';
        document.getElementById("divporcentaje").style.display = 'inline';
    }else if(document.getElementById("tipo_fraccion").value == ""){
        document.getElementById("divcargo").style.display = 'none';
        document.getElementById("divporcentaje").style.display = 'none';
    }
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_aseguradora(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_aseguradora').hide();
    } else {
        $.post("./controllers/cargosno/obt_aseguradora.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_aseguradora').show();
                $('#autoSuggestionsList_aseguradora').html(data);
            }
        });
    }
} 

function fill_aseguradora(thisValue) {
    $('#nombre_cliente').val(thisValue);
    setTimeout("$('#suggestions_aseguradora').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_cliente1(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cliente1').hide();
    } else {
        $.post("./controllers/cargosno/obt_cliente1.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cliente1').show();
                $('#autoSuggestionsList_cliente1').html(data);
            }
        });
    }
} 

function fill_cliente1(thisValue) {
    $('#nombre_cliente1').val(thisValue);
    setTimeout("$('#suggestions_cliente1').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_cliente2(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cliente2').hide();
    } else {
        $.post("./controllers/cargosno/obt_cliente2.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cliente2').show();
                $('#autoSuggestionsList_cliente2').html(data);
            }
        });
    }
} 

function fill_cliente2(thisValue) {
    $('#nombre_cliente2').val(thisValue);
    setTimeout("$('#suggestions_cliente2').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_cliente3(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cliente3').hide();
    } else {
        $.post("./controllers/cargosno/obt_cliente3.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cliente3').show();
                $('#autoSuggestionsList_cliente3').html(data);
            }
        });
    }
} 

function fill_cliente3(thisValue) {
    $('#nombre_cliente3').val(thisValue);
    setTimeout("$('#suggestions_cliente3').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_cliente4(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cliente4').hide();
    } else {
        $.post("./controllers/cargosno/obt_cliente4.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cliente4').show();
                $('#autoSuggestionsList_cliente4').html(data);
            }
        });
    }
} 

function fill_cliente4(thisValue) {
    $('#nombre_cliente4').val(thisValue);
    setTimeout("$('#suggestions_cliente4').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_cliente5(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cliente5').hide();
    } else {
        $.post("./controllers/cargosno/obt_cliente5.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cliente5').show();
                $('#autoSuggestionsList_cliente5').html(data);
            }
        });
    }
} 

function fill_cliente5(thisValue) {
    $('#nombre_cliente5').val(thisValue);
    setTimeout("$('#suggestions_cliente5').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_cliente6(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cliente6').hide();
    } else {
        $.post("./controllers/cargosno/obt_cliente6.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cliente6').show();
                $('#autoSuggestionsList_cliente6').html(data);
            }
        });
    }
} 

function fill_cliente6(thisValue) {
    $('#nombre_cliente6').val(thisValue);
    setTimeout("$('#suggestions_cliente6').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_cliente7(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cliente7').hide();
    } else {
        $.post("./controllers/cargosno/obt_cliente7.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cliente7').show();
                $('#autoSuggestionsList_cliente7').html(data);
            }
        });
    }
} 

function fill_cliente7(thisValue) {
    $('#nombre_cliente7').val(thisValue);
    setTimeout("$('#suggestions_cliente7').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_cliente8(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cliente8').hide();
    } else {
        $.post("./controllers/cargosno/obt_cliente8.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cliente8').show();
                $('#autoSuggestionsList_cliente8').html(data);
            }
        });
    }
} 

function fill_cliente8(thisValue) {
    $('#nombre_cliente8').val(thisValue);
    setTimeout("$('#suggestions_cliente8').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_cliente9(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cliente9').hide();
    } else {
        $.post("./controllers/cargosno/obt_cliente9.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cliente9').show();
                $('#autoSuggestionsList_cliente9').html(data);
            }
        });
    }
} 

function fill_cliente9(thisValue) {
    $('#nombre_cliente9').val(thisValue);
    setTimeout("$('#suggestions_cliente9').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function lookup_cliente10(inputString) {
    if(inputString.length == 0) {
        $('#suggestions_cliente10').hide();
    } else {
        $.post("./controllers/cargosno/obt_cliente10.php", {queryString: ""+inputString+""}, function(data){
            if(data.length >0) {
                $('#suggestions_cliente10').show();
                $('#autoSuggestionsList_cliente10').html(data);
            }
        });
    }
} 

function fill_cliente10(thisValue) {
    $('#nombre_cliente10').val(thisValue);
    setTimeout("$('#suggestions_cliente10').hide();", 200);
}

//------------------------------------------------------------------------------------------------------------------------------------

function handleCheckboxChange(checkbox) {
    if(checkbox.checked) {
        document.getElementById("divporpte").style.display = 'inline';
    }else {
        document.getElementById("divporpte").style.display = 'none';
    }
}

//------------------------------------------------------------------------------------------------------------------------------------

function handleCheckboxChanges(checkbox) {
    if(checkbox.checked) {
        document.getElementById("divcarpte").style.display = 'inline';
    }else {
        document.getElementById("divcarpte").style.display = 'none';
    }
}

//------------------------------------------------------------------------------------------------------------------------------------