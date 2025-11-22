<?php
require_once('../config/sesiones.php');
require_once('../models/empleados.models.php');

$Empleados = new Empleados();

switch ($_GET["op"]) {

    case "todos":
        $datos = $Empleados->todos();
        $lista = [];
        while ($row = mysqli_fetch_assoc($datos)) {
            $lista[] = $row;
        }
        echo json_encode($lista);
    break;

    case "uno":
        $id = $_GET["id"];
        echo json_encode($Empleados->uno($id));
    break;

    case "insertar":
        $res = $Empleados->insertar($_POST["nombres"], $_POST["apellidos"], $_POST["cedula"], $_POST["telefono"], $_POST["direccion"]);
        echo json_encode($res);
    break;

    case "actualizar":
        $res = $Empleados->actualizar($_POST["id"], $_POST["nombres"], $_POST["apellidos"], $_POST["cedula"], $_POST["telefono"], $_POST["direccion"]);
        echo json_encode($res);
    break;

    case "eliminar":
        echo json_encode($Empleados->eliminar($_GET["id"]));
    break;
}
?>