<?php
   include 'conexion.php'; 
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
</head>

<body>


    <!-- Nav -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">        
            <a href="#" class="navbar-brand fw-bold">Logo</a>
            <button type="button" class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto" >
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Acerca De</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Servicios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contactos.html">Contactos</a>
                    </li>            
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
     <header class="bg-primary text-white text-center py-5">
        <h1 class="display-5 fw-bold">Bienvenidos a mi web</h1>
        <p class="lead">Ejemplo básico de un sitio con bootstrap</p>
        <a href="#" class="btn btn-light btn-lg mt-3">Ver más</a>
     </header>

     <!-- Main -->
      <main class="container my-5" >
        <section class="mb-5" >
            <h2 class="text-center mb-4">Sobre Nosotros</h2>
            <div class="row">
                <div class="col-md-6">
                    <img class="img-fluid rounded shadow" src="https://picsum.photos/id/1081/600/400" alt="">
                </div>
                <div class="col-md-6 d-flex align-items-center">
                    <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Doloribus vero porro soluta excepturi assumenda mollitia, molestias nostrum, repudiandae modi deleniti, recusandae explicabo a pariatur error atque cupiditate similique dolorum illo.</p>
                </div>
            </div>
        </section>

        <section>
            <h2 class="text-center mb-4">Articulos Nuevos</h2>
            <div class="row g-4">
                <!-- Articulo 1 -->
                <?php
                    $sql = $conexion->query("select * from articulos limit 3;");                                        
                    while($respuesta = $sql->fetch_object()){
                ?>                           
                    <article class="col-md-4">
                        <div class="card h-100">
                            <img 
                                class="card-img-top" 
                                src="https://picsum.photos/id/250/600/400" 
                                alt="<?php echo $respuesta->tituloImagen;  ?>"
                            >
                            <div class="card-body">
                                <p class="card-title"><?php echo $respuesta->tituloArticulo; ?></p>
                                <p class="card-text"><?php echo $respuesta->descripcionArticulo; ?></p>
                                <a class="btn btn-primary" href="#">Ver más</a>
                            </div>
                        </div>
                    </article>
               <?php
                   }
                ?> 
                <!-- Articulo 2 -->
                <!-- <article class="col-md-4">
                    <div class="card h-100">
                        <img class="card-img-top" src="https://picsum.photos/id/250/600/400" alt="">
                        <div class="card-body">
                            <h5 class="card-title">Camara Antigua</h5>
                            <p class="card-text">Cama antigua marca Nokia en full HD .</p>
                            <a class="btn btn-primary" href="#">Ver más</a>
                        </div>
                    </div>
                </article> -->
                
                <!-- Articulo 3 -->
                <!-- <article class="col-md-4">
                    <div class="card h-100">
                        <img class="card-img-top" src="https://picsum.photos/id/250/600/400" alt="">
                        <div class="card-body">
                            <h5 class="card-title">Camara Antigua</h5>
                            <p class="card-text">Cama antigua marca Nokia en full HD .</p>
                            <a class="btn btn-primary" href="#">Ver más</a>
                        </div>
                    </div>
                </article> -->
            </div>
        </section>
      </main>

      <!-- Footer -->
      <footer class="bg-dark text-white text-center py-4">
        <div class="container">
            <p class="mb-1">&copy; 2025 MiSitio. Todos los derechos reservados</p>
            <a class="text-white me-3" href="#">Privacidad</a>
            <a class="text-white" href="#">Términos</a>
        </div>
      </footer>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
</body>

</html>