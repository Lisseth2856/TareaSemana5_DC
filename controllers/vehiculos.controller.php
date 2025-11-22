<?php
error_reporting(0);
require_once('../config/sesiones.php');
require_once("../models/vehiculos.models.php");

$Vehiculos = new Vehiculos;

switch ($_GET["op"]) {

    case 'todos':
        $datos = $Vehiculos->todos();
        $todos = array();
        while ($row = mysqli_fetch_assoc($datos)) {
            $todos[] = $row;
        }
        echo json_encode($todos);
        break;

    case 'uno':
        $id = isset($_GET['id']) ? $_GET['id'] : 0;
        $fila = $Vehiculos->obtener($id);
        echo json_encode($fila);
        break;

    case 'guardar':
        $id_cliente = isset($_POST['id_cliente']) ? $_POST['id_cliente'] : 0;
        $marca = isset($_POST['marca']) ? $_POST['marca'] : '';
        $modelo = isset($_POST['modelo']) ? $_POST['modelo'] : '';
        $anio = isset($_POST['anio']) ? $_POST['anio'] : 0;
        $tipo_motor = isset($_POST['tipo_motor']) ? $_POST['tipo_motor'] : 'dos_tiempos';
        $res = $Vehiculos->crear($id_cliente, $marca, $modelo, $anio, $tipo_motor);
        if ($res) echo json_encode(array("status" => true, "insert_id" => $res));
        else echo json_encode(array("status" => false));
        break;

    case 'actualizar':
        $id = isset($_POST['id']) ? $_POST['id'] : 0;
        $id_cliente = isset($_POST['id_cliente']) ? $_POST['id_cliente'] : 0;
        $marca = isset($_POST['marca']) ? $_POST['marca'] : '';
        $modelo = isset($_POST['modelo']) ? $_POST['modelo'] : '';
        $anio = isset($_POST['anio']) ? $_POST['anio'] : 0;
        $tipo_motor = isset($_POST['tipo_motor']) ? $_POST['tipo_motor'] : 'dos_tiempos';
        $res = $Vehiculos->actualizar($id, $id_cliente, $marca, $modelo, $anio, $tipo_motor);
        echo json_encode(array("status" => $res ? true : false));
        break;

    case 'eliminar':
        $id = isset($_GET['id']) ? $_GET['id'] : 0;
        $res = $Vehiculos->eliminar($id);
        echo json_encode(array("status" => $res ? true : false));
        break;

    default:
        echo json_encode(array("status" => false, "message" => "Operación no encontrada"));
        break;
}
?>