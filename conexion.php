<?php 
    $conexion = new mysqli(
        '127.0.0.1',
        'moncada',
        '19921998',
        'web1');

    if($conexion->connect_error){
        echo 'Problemas con la conexión.';
    }
    /*  else{
        echo 'Conexión exitosa';
    }  */

    
?>