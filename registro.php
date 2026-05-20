<?php

$dato1 = isset($_POST['nombre']) ? $_POST['nombre'] : 'No existe';

$dato2 = isset($_POST['correo']) ? $_POST['correo'] : 'No existe';

$dato3 = isset($_POST['edad']) ? $_POST['edad'] : 'No existe';

if (empty($_POST['nombre'])) {

    $dato1 = "Nombre es obligatorio";

}

echo $dato1 . '<br>' . $dato2 . '<br>' . $dato3;

?>