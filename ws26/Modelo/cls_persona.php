<?php

require_once __DIR__ . '/cls_conexion.php';

class cls_persona
{
    public function login($usu, $cla)
    {
        $conex = new cls_conexion();
        $conex->conectar();

        $sentencia = sprintf(
            "SELECT * FROM persona WHERE ci_persona='%s' AND clave_persona='%s'",
            $usu,
            $cla
        );

        $rs = mysqli_query($conex->conexion, $sentencia);

        return $rs;
    }

    public function insert($cedula, $nombre, $apellido, $clave, $correo)
    {
        $conex = new cls_conexion();
        $conex->conectar();

        $sentencia = sprintf(
            "INSERT INTO persona
            (ci_persona, nom_persona, ape_persona, clave_persona, correo_persona)
            VALUES ('%s','%s','%s','%s','%s')",
            $cedula,
            $nombre,
            $apellido,
            $clave,
            $correo
        );

        $rs = mysqli_query($conex->conexion, $sentencia);

        return $rs;
    }

    public function actualizar($nombre, $apellido, $correo, $clave, $cod_persona)
    {
        $conex = new cls_conexion();
        $conex->conectar();

        $sentencia = sprintf(
            "UPDATE persona
            SET nom_persona='%s',
                ape_persona='%s',
                correo_persona='%s',
                clave_persona='%s'
            WHERE cod_persona='%s'",
            $nombre,
            $apellido,
            $correo,
            $clave,
            $cod_persona
    );

    $rs = mysqli_query($conex->conexion, $sentencia);

    return $rs;
    }

    public function eliminar($cod_persona)
    {
        $conex = new cls_conexion();
        $conex->conectar();

        $sentencia = sprintf(
            "DELETE FROM persona WHERE cod_persona='%s'",
            $cod_persona
        );

    $rs = mysqli_query($conex->conexion, $sentencia);

    return $rs;
    }

    public function consultarCambioClave($cedula, $correo)
{
    $conex = new cls_conexion();
    $conex->conectar();

    $sentencia = sprintf(
        "SELECT * FROM persona
        WHERE ci_persona='%s'
        AND correo_persona='%s'",
        $cedula,
        $correo
    );

    $rs = mysqli_query($conex->conexion, $sentencia);

    return $rs;
}

public function cambiarClave($clave, $cod_persona)
{
    $conex = new cls_conexion();
    $conex->conectar();

    $sentencia = sprintf(
        "UPDATE persona
        SET clave_persona='%s'
        WHERE cod_persona='%s'",
        $clave,
        $cod_persona
    );

    $rs = mysqli_query($conex->conexion, $sentencia);

    return $rs;
}

public function verificarCedula($cedula)
{
    $conex = new cls_conexion();
    $conex->conectar();

    $sentencia = mysqli_prepare(
        $conex->conexion,
        "SELECT cod_persona FROM persona WHERE ci_persona = ?"
    );
    mysqli_stmt_bind_param($sentencia, 's', $cedula);
    mysqli_stmt_execute($sentencia);

    return mysqli_stmt_get_result($sentencia);
}
}

?>