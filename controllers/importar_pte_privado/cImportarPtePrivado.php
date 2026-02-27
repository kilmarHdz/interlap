<?php
    // session_start();
    if (!isset($_SESSION['vsUser']) || empty($_SESSION['vsUser'])) {
        // header("Location: index.php?acc=vlogin");
        echo "<script>top.location.replace('../../index.php?acc=vlogin');</script>";
        exit;
    }
?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
    require_once("./models/conexion-latin1.php");
    require("./models/importar_pte_privado/mImportarPtePrivado.php");

    $obj = new ImportarPtePrivado();
    switch ($action_imp_pte_priv) {
        case 1://Vista del Formulario.
            require("./views/importar_pte_privado/vImportarPtePrivado.php");
            break;
        case 2:
            $id_pte_priv = trim($_POST['id_pac']);
            
            try {
                $obj->UpdatePacientePrivadoEstado($conx, $id_pte_priv);

                echo "<script>"."Swal.fire({
                    icon: 'success',
                    title: 'Paciente importado exitosamente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=exp&pid=$id_pte_priv'+'>ACEPTAR</a>',
                })"."</script>";

            } catch (Exception $e) {
                echo "<script>"."Swal.fire({
                    icon: 'error',
                    title: 'Error al importar Paciente.',
                    text: '',
                    confirmButtonText: 'Aceptar',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    allowEnterKey: false,
                    stopKeydownPropagation: false,
                    showConfirmButton: false,
                    html: '<br><a href='+'index.php?acc=vImportarPTEPrivado'+'>ACEPTAR</a>',
                })"."</script>";

                $e->getMessage();
            }
            break;
        default:
            # code...
            break;
    }
?>