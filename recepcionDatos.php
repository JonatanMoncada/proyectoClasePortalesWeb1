<?php
    $nombre = "";
    $apellido = "";
    $telefono = "";
    $correo = "";
    $mensaje = "";
    $errores = "";
    
   if($_REQUEST['txtNombre'] !== "" && $_REQUEST['txtApellido'] !== ""){
       $nombre = $_REQUEST['txtNombre'];
       $apellido = $_REQUEST['txtApellido'];
       $telefono = $_REQUEST['txtTelefono'];
       $correo = $_REQUEST['txtCorreo'];
       $mensaje = $_REQUEST['txtMensaje'];   
    
    }
    else{
       $errores = "Debe llenar los datos del formulario";
       header( "refresh:5; url=contactos.html" );      
    } 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" />
</head>
<body>
    <div class="container-md mt-5 border border-1 p-3 rounded-2">
        <h2 class="text-center">Datos recibidos del contacto</h2>
        <div>
            <p><?php echo "Nombre: $nombre"; ?></p>
            <p><?php echo "Apellido: $apellido"; ?></p>
            <p><?php echo "Teléfono: $telefono"; ?></p>
            <p><?php echo "Correo: $correo"; ?></p>
            <p><?php echo "Mensaje:$mensaje"; ?></p>
            <?php
                if(!$errores){
                    echo "<a href=contactos.html class='btn btn-primary text-center'>Regresar</a>";
                }
                else{
                    echo "<div class='alert alert-danger' role='alert'>$errores</div>";
                }
            ?>
        </div>
    </div>
</body>
</html>