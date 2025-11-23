<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include_once "app/views/sections/css.php";?>
    <link rel="stylesheet" href="public_html/css/style.css">
    <link rel="stylesheet" href="public_html/css/graficas.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <?php include_once "app/views/sections/logo.php";?>
    <title>Artesanía-Inicio</title>
</head>
<body>
    <div class="container"> 
        <section id="menu">
            <?php include_once "app/views/sections/menu.php";?>
        </section> 
        <section id="contenido">
            <div class="resumen-administrativo">
                <h2>Resumen Administrativo</h2>
            </div> 
            <div class="image-container">
                <img src="public_html/images/inicio.jpg" alt="Imagen de fondo">
            </div>
            <div class="stats">
                <div class="stat-card bajo-stock">
                    <h3><i class="bi bi-box-seam"></i> Productos en Stock</h3>
                    <p id="productosStock">Cargando...</p>
                    <div class="actions">
                        <button onclick="location.href='productos'">Ver Inventario</button>
                    </div>
                </div>
                <div class="stat-card bajo-stock">
                    <h3><i class="bi bi-cart-check"></i> Ventas Totales</h3>
                    <p id="ventasTotales">Cargando...</p>
                    <div class="actions">
                        <button onclick="location.href='venta'">Ver Ventas</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Nuevo Contenedor para el Tablero de Control -->
        <section id="contenido">
            <div class="resumen-administrativo">
                    <h2>Tablero de Control</h2>

                    
                    <div class="grafico-container grafico-flex">
                    <div class="grafico">
                    <!-- 🔄 Contenedor que agrupa todo para exportar -->
                            <div id="contenedorGraficasPDF">

                            <!-- 🥧 Gráfico de Pastel -->
                            <div class="grafico-container grafico-flex">
                                <canvas id="graficoPastel"></canvas>
                                <ul id="listaResumenVentas" class="resumen-ventas"></ul>
                            </div>

                            <!-- 📊 Gráfico de Barras -->
                            <div class="grafico-container grafico-flex">
                                <canvas id="graficoBarras"></canvas>
                            </div>

                            <!-- 📈 Gráfico de Líneas -->
                            <div class="grafico-container grafico-flex">
                                <canvas id="graficoLineas"></canvas>
                            </div>

                            <!-- 🏆 Gráfico Top 5 productos más vendidos -->
                            <div class="grafico-container grafico-flex">
                                <canvas id="graficoTop5"></canvas>
                            </div>

                            </div>

        <section>

            <!-- 📥 Botón para descargar todo como PDF -->
            <div style="text-align: center; margin-top: 20px;">
            <button id="descargarGraficas" class="btn btn-success">📥 Descargar todas las gráficas</button>
            </div>

        </div>
                </section>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

        <script src="<?php echo URL; ?>public_html/customjs/menu.js"></script>
        <script src="<?php echo URL; ?>public_html/customjs/dashboard.js"></script>
    </div>
    <section id="pie">
        <?php include_once "app/views/sections/footer.php";?>
    </section>
</body>
</html>
