<?php

require_once __DIR__ . '/cls_conexion.php';

class cls_contacto
{
    public function listar($cod_persona)
    {
        $conex = new cls_conexion();
        $conex->conectar();

        $sentencia = sprintf(
            "SELECT *
             FROM contacto
             WHERE persona_cod_persona='%s'",
            $cod_persona
        );

        $rs = mysqli_query($conex->conexion, $sentencia);

        return $rs;
    }

    public function insert($nombre, $apellido, $telefono, $correo, $cod_persona)
    {
        $conex = new cls_conexion();
        $conex->conectar();

        $sentencia = sprintf(
            "INSERT INTO contacto
            (nom_contacto, ape_contacto, telefono_contacto, email_contacto, persona_cod_persona)
            VALUES ('%s','%s','%s','%s','%s')",
            $nombre,
            $apellido,
            $telefono,
            $correo,
            $cod_persona
        );

        $rs = mysqli_query($conex->conexion, $sentencia);

        return $rs;
    }

    public function consulta($cod_contacto)
    {
        $conex = new cls_conexion();
        $conex->conectar();

        $sentencia = mysqli_prepare(
            $conex->conexion,
            "SELECT * FROM contacto WHERE cod_contacto = ?"
        );
        mysqli_stmt_bind_param($sentencia, 'i', $cod_contacto);
        mysqli_stmt_execute($sentencia);

        return mysqli_stmt_get_result($sentencia);
    }

    public function actualizar($cod_contacto, $nombre, $apellido, $telefono, $correo)
    {
        $conex = new cls_conexion();
        $conex->conectar();

        $sentencia = mysqli_prepare(
            $conex->conexion,
            "UPDATE contacto SET nom_contacto = ?, ape_contacto = ?,
             telefono_contacto = ?, email_contacto = ? WHERE cod_contacto = ?"
        );
        mysqli_stmt_bind_param(
            $sentencia,
            'ssssi',
            $nombre,
            $apellido,
            $telefono,
            $correo,
            $cod_contacto
        );

        return mysqli_stmt_execute($sentencia);
    }

    public function eliminar($cod_contacto)
    {
        $conex = new cls_conexion();
        $conex->conectar();

        $sentencia = mysqli_prepare(
            $conex->conexion,
            "DELETE FROM contacto WHERE cod_contacto = ?"
        );
        mysqli_stmt_bind_param($sentencia, 'i', $cod_contacto);

        return mysqli_stmt_execute($sentencia) && mysqli_stmt_affected_rows($sentencia) > 0;
    }
}

?>
