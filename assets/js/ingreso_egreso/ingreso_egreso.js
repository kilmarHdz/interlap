// function cambio(divid,buttshow){
//     var valor = document.getElementById(buttshow).value;

//     if(valor == "Ver"){
//         document.getElementById(divid).style.display = 'inline';
//         document.getElementById(buttshow).value = "Ocultar";
//         document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bver\b/,'ocultar');
//     }else{
//         document.getElementById(divid).style.display = 'none';
//         document.getElementById(buttshow).value = "Ver";
//         document.getElementById(buttshow).className = document.getElementById(buttshow).className.replace(/\bocultar\b/,'ver');
//     }
// }
function cambio(divid) {
  var elemento = document.getElementById(divid);

  if (!elemento.style.display || elemento.style.display === "none") {
    elemento.style.display = "block";
  } else {
    elemento.style.display = "none";
  }
}
//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function doseguro() {
  var valor = document.getElementById("tieneseguro").value;

  if (valor == "s") {
    document.getElementById("segurodiv1").style.display = "inline";
    document.getElementById("segurodiv2").style.display = "inline";
    document.getElementById("polizadiv1").style.display = "inline";
    document.getElementById("polizadiv2").style.display = "inline";
  } else {
    document.getElementById("segurodiv1").style.display = "none";
    document.getElementById("segurodiv2").style.display = "none";
    document.getElementById("polizadiv1").style.display = "none";
    document.getElementById("polizadiv2").style.display = "none";
  }
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function dotipocir() {
  let valor = document.getElementById("cirugiaprogramada").value;

  if (valor == "SI") {
    document.getElementById("cirdiv1").style.display = "inline";
    document.getElementById("cirdiv2").style.display = 'inline';
    // document.getElementById("anestesiadiv1").style.display = 'inline';
    // document.getElementById("anestesiadiv2").style.display = 'inline';
    // document.getElementById("ant").style.display = "inline";
  } else {
    document.getElementById("cirdiv1").style.display = "none";
    document.getElementById("cirdiv2").style.display = 'none';
    document.getElementById("polizadiv1").style.display = "none";
    // document.getElementById("anestesiadiv2").style.display = 'none';
    document.getElementById("ant").style.display = "none";
  }
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_medico_a_cargo(cirujano) {
  if (cirujano.length == 0) {
    $("#suggestions_medico_a_cargo").hide();
  } else {
    $.post(
      "controllers/ingreso_egreso/obt_cirujano.php",
      { queryString: "" + cirujano + "" },
      function (data) {
        if (data.length > 0) {
          $("#suggestions_medico_a_cargo").show();
          $("#autoSuggestionsList_medico_a_cargo").html(data);
        }
      },
    );
  }
}

function fill_medico_a_cargo(thisValue) {
  $("#medico_a_cargo").val(thisValue);
  setTimeout("$('#suggestions_medico_a_cargo').hide();", 200);
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_cirugia_programada(cirujano) {
  if (cirujano.length == 0) {
    $("#suggestions_cirugia_programada").hide();
  } else {
    $.post(
      "controllers/ingreso_egreso/obt_cirugias.php",
      { queryString: "" + cirujano + "" },
      function (data) {
        if (data.length > 0) {
          $("#suggestions_cirugia_programada").show();
          $("#autoSuggestionsList_cirugia_programada").html(data);
        }
      },
    );
  }
}

function fill_cirugia_programada(thisValue) {
  $("#cirugia_programada").val(thisValue);
  setTimeout("$('#suggestions_cirugia_programada').hide();", 200);
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_anestesiologo(cirujano) {
  if (cirujano.length == 0) {
    $("#suggestions_anestesiologo").hide();
  } else {
    $.post(
      "controllers/ingreso_egreso/obt_cirujano2.php",
      { queryString: "" + cirujano + "" },
      function (data) {
        if (data.length > 0) {
          $("#suggestions_anestesiologo").show();
          $("#autoSuggestionsList_anestesiologo").html(data);
        }
      },
    );
  }
}

function fill_anestesiologo(thisValue) {
  $("#anestesiologo").val(thisValue);
  setTimeout("$('#suggestions_anestesiologo').hide();", 200);
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_cirugia_egreso(cirujano) {
  if (cirujano.length == 0) {
    $("#suggestions_cirugia_egreso").hide();
  } else {
    $.post(
      "controllers/ingreso_egreso/obt_cirugias2.php",
      { queryString: "" + cirujano + "" },
      function (data) {
        if (data.length > 0) {
          $("#suggestions_cirugia_egreso").show();
          $("#autoSuggestionsList_cirugia_egreso").html(data);
        }
      },
    );
  }
}

function fill_cirugia_egreso(thisValue) {
  $("#cirugia_egreso").val(thisValue);
  setTimeout("$('#suggestions_cirugia_egreso').hide();", 200);
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_medico_egreso(cirujano) {
  if (cirujano.length == 0) {
    $("#suggestions_medico_egreso").hide();
  } else {
    $.post(
      "controllers/ingreso_egreso/obt_cirujano3.php",
      { queryString: "" + cirujano + "" },
      function (data) {
        if (data.length > 0) {
          $("#suggestions_medico_egreso").show();
          $("#autoSuggestionsList_medico_egreso").html(data);
        }
      },
    );
  }
}

function fill_medico_egreso(thisValue) {
  $("#medico_egreso").val(thisValue);
  setTimeout("$('#suggestions_medico_egreso').hide();", 200);
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------

function lookup_enfermeria_responsable(cirujano) {
  if (cirujano.length == 0) {
    $("#suggestions_enfermeria_responsable").hide();
  } else {
    $.post(
      "controllers/ingreso_egreso/obt_cirujano4.php",
      { queryString: "" + cirujano + "" },
      function (data) {
        if (data.length > 0) {
          $("#suggestions_enfermeria_responsable").show();
          $("#autoSuggestionsList_enfermeria_responsable").html(data);
        }
      },
    );
  }
}

function fill_enfermeria_responsable(thisValue) {
  $("#enfermeria_responsable").val(thisValue);
  setTimeout("$('#suggestions_enfermeria_responsable').hide();", 200);
}

//----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------
