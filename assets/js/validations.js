// document.getElementById('usuario').addEventListener('keyup', myFunction);

// function myFunction() {
//     var inputs = document.getElementById('usuario');

//     if (inputs.value == '') {
//         inputs.classList.add('input-invalid');
//         inputs.classList.remove('input-valid');
//     } else {
//         inputs.classList.remove('input-invalid');
//         inputs.classList.add('input-valid');
//     }
// }
var inputs = document.getElementsByClassName('input-validate');

for (var i = 0; i < inputs.length; i++) {
  inputs[i].addEventListener('input', validateInput);
}

function validateInput(event) {
  var input = event.target;

  if (input.classList.contains('initial-check')) {
    checkValidity(input);
    input.classList.remove('initial-check');
  } else {
    checkValidity(input);
  }
}

function checkValidity(input) {
  if (input.value === '') {
    input.classList.add('input-invalid');
    input.classList.remove('input-valid');
  } else {
    input.classList.remove('input-invalid');
    input.classList.add('input-valid');
  }
}
    


