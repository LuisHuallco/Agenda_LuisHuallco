<?php

header ('Access-Control-Allow-Origin: *');
header ('Access-Control-Allow-Credentials:true');
header ('Access-Control-Allow-Methods: PUT,GET,POST,DELETE,OPTIONS');
header ('Access-Control-Allow-Headers: Origin, Content-Type, Authorization, Accept, X-Requested-With, x-xsrf-token');
header ('Content-Type:application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

require_once 'Modelo/cls_persona.php';

$post = json_decode(file_get_contents('php://input'), true);

if ($post == null) {
    echo json_encode(array(
        "estado" => false,
        "mensaje" => "No se recibieron datos"
    ));
    exit;
}

if ($post['accion'] == 'loggin')
{
    $persona = new cls_persona();

    $rs = $persona->login(
        $post['usuario'],
        $post['clave']
    );

    if (mysqli_num_rows($rs) > 0)
    {
        $row = mysqli_fetch_assoc($rs);

        $respuesta = json_encode(array(
            "estado" => true,
            "codigo" => $row['cod_persona']
        ));
    }
    else
    {
        $respuesta = json_encode(array(
            "estado" => false,
            "mensaje" => "Usuario o clave incorrecto"
        ));
    }

    echo $respuesta;
}
if ($post['accion'] == 'vcedula')
{
    $persona = new cls_persona();
    $rs = $persona->verificarCedula($post['cedula']);

    if ($rs && mysqli_num_rows($rs) > 0)
    {
        echo json_encode(array(
            "estado" => true,
            "mensaje" => "Cédula ya registrada"
        ));
    }
    else
    {
        echo json_encode(array(
            "estado" => false,
            "mensaje" => ""
        ));
    }
}

if ($post['accion'] == 'crear')
{
    $persona = new cls_persona();

    $rs = $persona->insert(
        $post['cedula'],
        $post['nombre'],
        $post['apellido'],
        $post['clave'],
        $post['correo']
    );

    if ($rs)
    {
        $respuesta = json_encode(array(
            "estado" => true,
            "mensaje" => "Cuenta creada satisfactoriamente"
        ));
    }
    else
    {
        $respuesta = json_encode(array(
            "estado" => false,
            "mensaje" => "Error al crear la cuenta"
        ));
    }

    echo $respuesta;
}

if ($post['accion'] == 'actualizar')
{
    $persona = new cls_persona();

    $rs = $persona->actualizar(
        $post['nombre'],
        $post['apellido'],
        $post['correo'],
        $post['clave'],
        $post['codigo']
    );

    if ($rs)
    {
        $respuesta = json_encode(array(
            "estado" => true,
            "mensaje" => "Registro actualizado correctamente"
        ));
    }
    else
    {
        $respuesta = json_encode(array(
            "estado" => false,
            "mensaje" => "Error al actualizar"
        ));
    }

    echo $respuesta;
}

if ($post['accion'] == 'eliminar')
{
    $persona = new cls_persona();

    $rs = $persona->eliminar(
        $post['codigo']
    );

    if ($rs)
    {
        $respuesta = json_encode(array(
            "estado" => true,
            "mensaje" => "Registro eliminado correctamente"
        ));
    }
    else
    {
        $respuesta = json_encode(array(
            "estado" => false,
            "mensaje" => "Error al eliminar"
        ));
    }

    echo $respuesta;
}

if ($post['accion'] == 'cclave')
{
    $persona = new cls_persona();

    $rs = $persona->consultarCambioClave(
        $post['cedula'],
        $post['correo']
    );

    if (mysqli_num_rows($rs) > 0)
    {
        $row = mysqli_fetch_assoc($rs);

        $actualizado = $persona->cambiarClave(
            $post['clave'],
            $row['cod_persona']
        );

        if ($actualizado)
        {
            $respuesta = json_encode(array(
                "estado" => true,
                "mensaje" => "Clave actualizada correctamente"
            ));
        }
        else
        {
            $respuesta = json_encode(array(
                "estado" => false,
                "mensaje" => "Error al actualizar la clave"
            ));
        }
    }
    else
    {
        $respuesta = json_encode(array(
            "estado" => false,
            "mensaje" => "Datos de verificacion invalidos"
        ));
    }

    echo $respuesta;
}

?>