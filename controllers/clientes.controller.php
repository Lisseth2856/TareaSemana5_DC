<?php
error_reporting(0);
require_once('../config/sesiones.php');
require_once("../models/clientes.models.php");

$Clientes = new Clientes;

switch ($_GET["op"]) {

    case 'todos':
        $datos = $Clientes->todos();
        $todos = array();
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;

    case 'uno':
        $id = isset($_GET['id']) ? $_GET['id'] : 0;
        $fila = $Clientes->obtener($id);
        echo json_encode($fila);
        break;

    case 'guardar':
        // Espera datos POST
        $nombres = isset($_POST['nombres']) ? $_POST['nombres'] : '';
        $apellidos = isset($_POST['apellidos']) ? $_POST['apellidos'] : '';
        $telefono = isset($_POST['telefono']) ? $_POST['telefono'] : '';
        $correo = isset($_POST['correo_electronico']) ? $_POST['correo_electronico'] : '';
        $res = $Clientes->crear($nombres, $apellidos, $telefono, $correo);
        if ($res) echo json_encode(array("status" => true, "insert_id" => $res));
        else echo json_encode(array("status" => false));
        break;

    case 'actualizar':
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        $nombres = isset($_POST['nombres']) ? $_POST['nombres'] : '';
        $apellidos = isset($_POST['apellidos']) ? $_POST['apellidos'] : '';
        $telefono = isset($_POST['telefono']) ? $_POST['telefono'] : '';
        $correo = isset($_POST['correo_electronico']) ? $_POST['correo_electronico'] : '';
        $res = $Clientes->actualizar($id, $nombres, $apellidos, $telefono, $correo);
        echo json_encode(array("status" => $res ? true : false));
        break;

    case 'eliminar':
        $id = isset($_GET['id']) ? $_GET['id'] : 0;
        $res = $Clientes->eliminar($id);
        echo json_encode(array("status" => $res ? true : false));
        break;

    default:
        echo json_encode(array("status" => false, "message" => "Operación no encontrada"));
        break;
}
?>