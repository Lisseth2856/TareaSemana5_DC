<?php
require_once('../config/conexion.php');

class Clientes
{
    // Listar todos los clientes activos
    public function todos()
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $sql = "SELECT * FROM clientes ORDER BY fecha_creacion DESC";
        $datos = mysqli_query($con, $sql);
        $con->close();
        return $datos;
    }

    // Obtener un cliente por id
    public function obtener($id)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = (int)$id;
        $sql = "SELECT * FROM clientes WHERE id = $id LIMIT 1";
        $datos = mysqli_query($con, $sql);
        $fila = mysqli_fetch_assoc($datos);
        $con->close();
        return $fila;
    }

    // Crear cliente
    public function crear($nombres, $apellidos, $telefono, $correo_electronico)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $nombres = mysqli_real_escape_string($con, $nombres);
        $apellidos = mysqli_real_escape_string($con, $apellidos);
        $telefono = mysqli_real_escape_string($con, $telefono);
        $correo_electronico = mysqli_real_escape_string($con, $correo_electronico);

        $sql = "INSERT INTO clientes (nombres, apellidos, telefono, correo_electronico) 
                VALUES ('$nombres', '$apellidos', '$telefono', '$correo_electronico')";
        $res = mysqli_query($con, $sql);
        $insert_id = mysqli_insert_id($con);
        $con->close();
        return ($res ? $insert_id : false);
    }

    // Actualizar cliente
    public function actualizar($id, $nombres, $apellidos, $telefono, $correo_electronico)
    {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $id = (int)$id;
        $nombres = mysqli_real_escape_string($con, $nombres);
        $apellidos = mysqli_real_escape_string($con, $apellidos);
        $telefono = mysqli_real_escape_string($con, $telefono);
        $correo_electronico = mysqli_real_escape_string($con, $correo_electronico);

        $sql = "UPDATE clientes SET 
                    nombres = '$nombres',
                    apellidos = '$apellidos',
                    telefono = '$telefono',
                    correo_electronico = '$correo_electronico'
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
        $sql = "DELETE FROM clientes WHERE id = $id";
        $res = mysqli_query($con, $sql);
        $con->close();
        return $res;
    }
}
?>