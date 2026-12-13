<?php

require_once 'Modelo/cls_contacto.php';

$post = json_decode(file_get_contents('php://input'), true);

if ($post == null) {
    echo json_encode(array(
        "estado" => false,
        "mensaje" => "No se recibieron datos"
    ));
    exit;
}

if ($post['accion'] == 'listar')
{
    $contacto = new cls_contacto();

    $rs = $contacto->listar(
        $post['cod_persona']
    );

    $datos = array();

    while ($row = mysqli_fetch_assoc($rs))
    {
        $datos[] = array(
            "codigo" => $row['cod_contacto'],
            "nombre" => $row['nom_contacto'],
            "apellido" => $row['ape_contacto'],
            "telefono" => $row['telefono_contacto'],
            "correo" => $row['email_contacto']
        );
    }

    echo json_encode(array(
        "estado" => true,
        "contactos" => $datos
    ));
}

if ($post['accion'] == 'crear')
{
    $contacto = new cls_contacto();

    $rs = $contacto->insert(
        $post['nombre'],
        $post['apellido'],
        $post['telefono'],
        $post['correo'],
        $post['cod_persona']
    );

    if ($rs)
    {
        $respuesta = json_encode(array(
            "estado" => true,
            "mensaje" => "Contacto guardado correctamente"
        ));
    }
    else
    {
        $respuesta = json_encode(array(
            "estado" => false,
            "mensaje" => "Error al guardar el contacto"
        ));
    }

    echo $respuesta;
}

if ($post['accion'] == 'consulta')
{
    $contacto = new cls_contacto();
    $cod_contacto = (int) ($post['cod_contacto'] ?? 0);
    $rs = $cod_contacto > 0 ? $contacto->consulta($cod_contacto) : false;

    if ($rs && mysqli_num_rows($rs) > 0)
    {
        $row = mysqli_fetch_assoc($rs);

        echo json_encode(array(
            "estado" => true,
            "codigo" => $row['cod_contacto'],
            "nombre" => $row['nom_contacto'],
            "apellido" => $row['ape_contacto'],
            "telefono" => $row['telefono_contacto'] ?? '',
            "correo" => $row['email_contacto'] ?? ''
        ));
    }
    else
    {
        echo json_encode(array(
            "estado" => false,
            "mensaje" => "Contacto no encontrado"
        ));
    }
}

if ($post['accion'] == 'actualizar')
{
    $contacto = new cls_contacto();
    $cod_contacto = (int) ($post['cod_contacto'] ?? 0);
    $existente = $cod_contacto > 0 ? $contacto->consulta($cod_contacto) : false;
    $rs = $existente && mysqli_num_rows($existente) > 0 && $contacto->actualizar(
        $cod_contacto,
        $post['nombre'],
        $post['apellido'],
        $post['telefono'],
        $post['correo']
    );

    echo json_encode(array(
        "estado" => $rs,
        "mensaje" => $rs ? "Contacto actualizado correctamente" : "Error al actualizar el contacto"
    ));
}

if ($post['accion'] == 'eliminar')
{
    $contacto = new cls_contacto();
    $cod_contacto = (int) ($post['cod_contacto'] ?? 0);
    $rs = $cod_contacto > 0 && $contacto->eliminar($cod_contacto);

    echo json_encode(array(
        "estado" => $rs,
        "mensaje" => $rs ? "Contacto eliminado correctamente" : "Error al eliminar el contacto"
    ));
}

?>
