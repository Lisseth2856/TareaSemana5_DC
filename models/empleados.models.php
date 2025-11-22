<?php
require_once('../config/conexion.php');

class Empleados {

    public function todos() {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $sql = "SELECT * FROM empleados ORDER BY fecha_creacion DESC";
        $datos = mysqli_query($con, $sql);
        $con->close();
        return $datos;
    }

    public function uno($id) {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $sql = "SELECT * FROM empleados WHERE id = $id";
        $datos = mysqli_query($con, $sql);
        $fila = mysqli_fetch_assoc($datos);
        $con->close();
        return $fila;
    }

    public function insertar($nombres, $apellidos, $cedula, $telefono, $direccion) {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();

        $sql = "INSERT INTO empleados (nombres, apellidos, cedula, telefono, direccion)
                VALUES ('$nombres', '$apellidos', '$cedula', '$telefono', '$direccion')";
        $res = mysqli_query($con, $sql);
        $id = mysqli_insert_id($con);
        $con->close();

        return ($res ? $id : false);
    }

    public function actualizar($id, $nombres, $apellidos, $cedula, $telefono, $direccion) {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();

        $sql = "UPDATE empleados SET 
                nombres='$nombres',
                apellidos='$apellidos',
                cedula='$cedula',
                telefono='$telefono',
                direccion='$direccion'
                WHERE id=$id";

        $res = mysqli_query($con, $sql);
        $con->close();
        return $res;
    }

    public function eliminar($id) {
        $con = new ClaseConectar();
        $con = $con->ProcedimientoConectar();
        $sql = "DELETE FROM empleados WHERE id=$id";
        $res = mysqli_query($con, $sql);
        $con->close();
        return $res;
    }
}
?>