<?php
   include '../../conexion.php';   

    if(isset($_FILES["Imagen"]) && $_FILES["Imagen"]["error"] === 0){
        
        $nombreImagen = $_FILES["Imagen"]["name"];
        $tamanioImagen = $_FILES['Imagen']['size'];
        $tipoImagen = $_FILES['Imagen']['type'];
        $rutaTemporalImagen = $_FILES['Imagen']['tmp_name'];
        $codigoErrorImagen = $_FILES['Imagen']['error'];        
        
        $rutaDestino = "imagenes/".$nombreImagen;

        if(move_uploaded_file($rutaTemporalImagen,$rutaDestino)){
            echo "Se ha cargado la imagen";
        }
        else{
            echo "No se pudo cargar la imagen";
        }
    }
    else{
        echo"No se envío ninguna imagen o ocurrio un error.";
    }
   
   /*  */
   /* echo "<h2>$nombreImagen</h2>";   
   echo "<h2>$tamanioImagen</h2>";   
   echo "<h2>$tipoImagen</h2>";   
   echo "<h2>$rutaTemporalImagen</h2>";
   echo "<h2>$codigoErrorImagen</h2>"; */

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
        <div class="container">
            <a class="navbar-brand" href="#">Tienda de cosmeticos</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarColor01" aria-controls="navbarColor01" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarColor01">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                <a class="nav-link active" href="#">Inicio
                    <span class="visually-hidden">(current)</span>
                </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Productos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Servicios</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Acera De</a>
                </li>                
            </ul>            
            </div>
        </div>
    </nav>    
    

    <div class="container mt-5 border border-1 border-black rounded p-3">
        <h2 class="display-3 text-center mb-3">
            Registro Artículo
        </h2>
        <form action="index.php" method="post" name="" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="exampleFormControlInput1" class="form-label">Imagen</label>
                        <input type="file" name="Imagen" class="form-control" id="exampleFormControlInput1" placeholder=""/ required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="exampleFormControlInput1" class="form-label">Título Artículo</label>
                            <input type="text" name="txtTituloArticulo" class="form-control" id="exampleFormControlInput1" placeholder="" />
                        </div>
                    </div>
                </div>
            </div>            
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label for="">Descripción Artículo</label>
                        <textarea name="txtDescripcionArticulo" placeholder="" class="form-control" id=""></textarea>
                    </div>
                </div>
            </div>
            <div class="row g-4 mt-3">
                <div class="col-md-6 text-end">
                    <button type="submit" class="btn btn-primary btn-lg">Registrar</button>
                </div>
                <div class="col-md-6 text-start">
                    <button type="reset" class="btn btn-danger btn-lg">Cancelar</button>
                </div>
            </div>
        </form>
    </div>

    <div class="container">    
        <table class="table table-hover mt-5">
            <thead>
                <tr class="table-primary">
                    <th scope="col">ID</th>
                    <th scope="col">Título Imagen</th>
                    <th scope="col">Título Artículo</th>
                    <th scope="col">Descripción Artículo</th>
                    <th scope="col" colspan="2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                
                <?php
                    $sql = $conexion->query("select * from articulos;");                                        
                    while($respuesta = $sql->fetch_object()){
                ?> 
                    <tr>
                        <th><?php echo $respuesta->idArticulo;  ?></th>
                        <td><?php echo $respuesta->tituloImagen;  ?></td>
                        <td><?php echo $respuesta->tituloArticulo;  ?></td>
                        <td><?php echo $respuesta->descripcionArticulo;  ?></td>
                        <td>Modificar</td>
                        <td>Eliminar</td>
                    </tr>
                <?php
                    }
                ?> 
            </tbody>
        </table>
    </div>
</body>
</html>