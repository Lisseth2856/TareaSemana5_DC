<?php
require_once('../config/conexion.php');

class Vehiculos
{
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        // trae datos de vehiculos con info del cliente
        $sql = "SELECT v.*, c.nombres as cliente_nombres, c.apellidos as cliente_apellidos
                FROM vehiculos v
                LEFT JOIN clientes c ON v.id_cliente = c.id
                ORDER BY v.fecha_creacion DESC";
        $datos = mysqli_query($con, $sql);
        $con->close();
        return $datos;
    }

    public function obtener($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = (int)$id;
        $sql = "SELECT * FROM vehiculos WHERE id = $id LIMIT 1";
        $datos = mysqli_query($con, $sql);
        $fila = mysqli_fetch_assoc($datos);
        $con->close();
        return $fila;
    }

    public function crear($id_cliente, $marca, $modelo, $anio, $tipo_motor)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id_cliente = (int)$id_cliente;
        $marca = mysqli_real_escape_string($con, $marca);
        $modelo = mysqli_real_escape_string($con, $modelo);
        $anio = (int)$anio;
        $tipo_motor = mysqli_real_escape_string($con, $tipo_motor);

        $sql = "INSERT INTO vehiculos (id_cliente, marca, modelo, anio, tipo_motor) 
                VALUES ($id_cliente, '$marca', '$modelo', $anio, '$tipo_motor')";
        $res = mysqli_query($con, $sql);
        $insert_id = mysqli_insert_id($con);
        $con->close();
        return ($res ? $insert_id : false);
    }

    public function actualizar($id, $id_cliente, $marca, $modelo, $anio, $tipo_motor)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = (int)$id;
        $id_cliente = (int)$id_cliente;
        $marca = mysqli_real_escape_string($con, $marca);
        $modelo = mysqli_real_escape_string($con, $modelo);
        $anio = (int)$anio;
        $tipo_motor = mysqli_real_escape_string($con, $tipo_motor);

        $sql = "UPDATE vehiculos SET
                    id_cliente = $id_cliente,
                    marca = '$marca',
                    modelo = '$modelo',
                    anio = $anio,
                    tipo_motor = '$tipo_motor'
                WHERE id = $id";
        $res = mysqli_query($con, $sql);
        $con->close();
        return $res;
    }

    public function eliminar($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = (int)$id;
        $sql = "DELETE FROM vehiculos WHERE id = $id";
        $res = mysqli_query($con, $sql);
        $con->close();
        return $res;
    }
}
?>