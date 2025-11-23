<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?php echo URL;?>public_html/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo URL; ?>public_html/css/botonesAnimados.css">
    <?php include_once "app/views/sections/logo.php"; ?>
      
     
    
    
    <!-- Enlace para Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css">
    <title>Inicio de sesión</title>
    <style>
        /* Estilo para aplicar imagen de fondo al body */
        body {
            background-image: url('<?php echo URL; ?>public_html/images/fondo2.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        .card {
            background-color: rgba(255, 255, 255, 0.95); /* Fondo blanco con un poco de transparencia */
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            padding: 20px;
            width: 100%;
            max-width: 400px;
            margin: auto;
        }
    </style>
</head>

<body class="pt-5 bg-dark">
    <div class="container">
        <div class="card col-md-6 col-sm-12 mx-auto">
            <div class="card-header">
                <h3 class="text-center">INICIO DE SESIÓN</h3>
            </div>
            <div class="card-body">
                <!-- Formulario de inicio de sesión -->
                <form action="login.php" method="post" id="formLogin">
                    <!-- Campo de usuario con ícono -->
                    <div class="input-group mb-3 mt-4">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <div class="form-floating">
                            <input type="text" class="form-control" id="usuario" name="nombre_usuario" placeholder="Usuario">
                            <label for="usuario">USUARIO</label>
                        </div>
                    </div>
                    <!-- Campo de contraseña con ícono -->
                    <div class="input-group mt-4">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <div class="form-floating">
                            <input type="password" class="form-control" id="password" name="contraseña_usuario" placeholder="Contraseña">
                            <label for="password">CONTRASEÑA</label>
                        </div>
                    </div>
                    <div class="alert alert-danger mt-3 d-none" role="alert" id="mensaje">
                        Mensaje de error!
                    </div>
                    <!-- Botón de iniciar sesión con ícono -->
                    <div class="d-grid gap-2 mt-5">
                        <button class="btn btn-primary boton-animado" type="submit">
                            <i class="bi bi-box-arrow-in-right"></i> INICIAR SESION
                        </button>
                    </div>
                    <p class="text-muted mt-5 text-center">ARTESANÍAS ADELITA&copy; 2025</p>
                </form>
            </div>
        </div>
    </div>
    <script src="<?php echo URL;?>public_html/customjs/api.js"></script>
    <script src="<?php echo URL;?>public_html/customjs/login.js?version=2"></script>
</body>

</html>
