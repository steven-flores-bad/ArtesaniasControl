<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
<link rel="stylesheet" href="public_html/css/submenu.css">

<section id="menu">
    <div class="menu-container">
        <div class="header-title">
            <h1>ARTESANÍAS ADELITA</h1>
        </div>
 
        <!-- Botón de menú hamburguesa -->
        <button class="menu-toggle" onclick="toggleMenu()">
            <i class="bi bi-list"></i>
        </button>

        <!-- Navegación principal -->
        <nav class="menu-items">
            <a href="<?php echo URL; ?>dashboard" class="<?php echo ($_SERVER['REQUEST_URI'] == '/Artesania/dashboard') ? 'active' : ''; 
            ?>"><i class="bi bi-house-door"></i> Inicio</a>
            <a href="<?php echo URL; ?>tipolinproductos" class="<?php echo ($_SERVER['REQUEST_URI'] == '/Artesania/tipolinproductos') ? 'active' : ''; 
            ?>"><i class="bi bi-box-seam"></i> Inventario</a>
            <a href="<?php echo URL; ?>cliente" class="<?php echo ($_SERVER['REQUEST_URI'] == '/Artesania/cliente') ? 'active' : ''; 
            ?>"><i class="bi bi-people"></i> Clientes</a>
            <a href="<?php echo URL; ?>proveedores" class="<?php echo ($_SERVER['REQUEST_URI'] == '/Artesania/proveedores') ? 'active' : ''; 
            ?>"><i class="bi bi-truck"></i> Proveedores</a>
            <a href="<?php echo URL; ?>compras" class="<?php echo ($_SERVER['REQUEST_URI'] == '/Artesania/compras') ? 'active' : ''; 
            ?>"><i class="bi bi-bag"></i> Compras</a>
            <a href="<?php echo URL; ?>venta" class="<?php echo ($_SERVER['REQUEST_URI'] == '/Artesania/venta') ? 'active' : ''
            ; ?>"><i class="bi bi-cart-check"></i> Ventas</a>
            

            <div class="dropdown">
                <a href="javascript:void(0);" onclick="toggleDropdown()"><i class="bi bi-graph-up"></i> Reportes</a>
                <div class="dropdown-content" id="reportesDropdown">
                    <a href="<?php echo URL; ?>compras/reporte"><i class="bi bi-bag"></i> Compras</a>
                    <a href="<?php echo URL; ?>venta/reporte"><i class="bi bi-cart-check"></i> Ventas</a>
                    <a href="<?php echo URL; ?>detalleventa/reporte"><i class="bi bi-cart-check"></i> Detalle ventas</a>
                    <a href="<?php echo URL; ?>detallecompras/reporte"><i class="bi bi-cart-check"></i> Detalle compras</a>
                    <a href="<?php echo URL; ?>kardex/reporte"><i class="bi bi-list-columns-reverse"></i> Movimientos</a>
                </div> 
            </div>  
        </nav>
            <!-- Gestión con submenú que se despliega al hacer clic -->
            <div class="dropdown">
                <a href="javascript:void(0);" onclick="toggleDropdown()"><i class="bi bi-grid"></i> Gestión</a>
                <div class="dropdown-content" id="gestionDropdown">
                    <a href="<?php echo URL; ?>usuarios"><i class="bi bi-person-circle"></i> Usuarios</a>
                    <a href="<?php echo URL; ?>empleados/mostrarEmpleados"><i class="bi bi-people"></i> Empleados</a>
                    <a href="<?php echo URL; ?>cargoempleado/mostrarCargos"><i class="bi bi-person-badge"></i> Cargos</a>
                <!--Se agrego permisos-->
                    <?php if ($_SESSION['user_tipo'] === 'Administrador') : ?>
                    <a href="<?php echo URL; ?>permisos"><i class="bi bi-shield-lock"></i> Permisos Temporales</a>
                    <a href="<?php echo URL; ?>logoperaciones"><i class="bi bi-clipboard-data"></i> Operaciones del Sistema</a>
                     <?php endif; ?>
                </div> 
            </div>  
        </nav> 

        <!-- Botón de cerrar sesión y avatar -->
        <button class="btn-logout" onclick="location.href='<?php echo URL; ?>cerrar'">
            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
        </button>
        <!-- <img src="<?php echo URL; ?>public_html/images/avatar.jpg" alt="" style="width:40px;"> -->
        <span class="username"><?php echo $_SESSION["user"];?></span>
    </div> 
</section>

<script>
    // JavaScript para mostrar y ocultar el submenú "Gestión" al hacer clic
    // function toggleDropdown() {
    //     var dropdown = document.getElementById("reportesDropdown");
    //     dropdown.style.display = (dropdown.style.display === "block") ? "none" : "block";
    // }

    // // Cierra el submenú si se hace clic fuera de él
    // window.onclick = function(event) {
    //     if (!event.target.matches('.dropdown a')) {
    //         var dropdowns = document.getElementsByClassName("dropdown-content");
    //         for (var i = 0; i < dropdowns.length; i++) {
    //             var openDropdown = dropdowns[i];
    //             if (openDropdown.style.display === "block") {
    //                 openDropdown.style.display = "none";
    //             }
    //         }
    //     }
    // }

    function toggleDropdown() {
        var dropdown = document.getElementById("gestionDropdown");
        dropdown.style.display = (dropdown.style.display === "block") ? "none" : "block";
    }

    // Cierra el submenú si se hace clic fuera de él
    window.onclick = function(event) {
        if (!event.target.matches('.dropdown a')) {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.style.display === "block") {
                    openDropdown.style.display = "none";
                }
            }
        }
    }
</script>
