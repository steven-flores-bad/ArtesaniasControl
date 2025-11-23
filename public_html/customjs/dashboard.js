
// 🔹 Variables globales para los gráficos
let graficoBarrasChart = null;
let graficoPastelChart = null;
let graficoLineasChart = null;

//Colores de grafica de pastel
function generarColores(cantidad) {
    const colores = [];
    for (let i = 0; i < cantidad; i++) {
        const color = `hsl(${(i * 360 / cantidad)}, 70%, 60%)`;
        colores.push(color);
    }
    return colores;
}

// 🔹 Función para actualizar las estadísticas
function actualizarEstadisticas() {
    fetch('app/views/sections/get_dashboard_data.php')
        .then(response => response.json())
        .then(data => {
             document.getElementById("productosStock").textContent = `${data.productos_stock} unidades disponibles`;
             document.getElementById("ventasTotales").textContent = `${data.ventas_totales} Ventas totales`;
        })
        .catch(error => console.error('❌ Error al obtener los datos de estadísticas:', error));
}

// 🔹 Función para resetear el canvas antes de crear un nuevo gráfico
function resetCanvas(canvasId) {
    const canvas = document.getElementById(canvasId);
    const parent = canvas.parentNode;
    parent.innerHTML = `<h3>${canvasId === 'graficoPastel' ? 'Ventas por Categoría' : 
        canvasId === 'graficoBarras' ? 'Productos en stock por categoria' :
        canvasId === 'graficoLineas' ? 'Ventas del Mes' :
        'Top 5 productos más vendidos del mes'}</h3><canvas id="${canvasId}"></canvas>`;
}

// 🔹 Función para generar las gráficas y sus resúmenes
function generarGraficas() {
    fetch('app/views/sections/api_datos.php')
        .then(response => response.json())
        .then(data => {
            const coloresGenerados = generarColores(data.pie.length);
            const mapaColores = {};
            data.pie.forEach((item, index) => {
                mapaColores[item.categoria] = coloresGenerados[index];
            });

            mostrarMensajeSiNoHayDatos(data.pie, 'graficoPastel', 'Ventas por Categoría');
            mostrarMensajeSiNoHayDatos(data.bar, 'graficoBarras', 'Productos en stock por categoria');
            mostrarMensajeSiNoHayDatos(data.line, 'graficoLineas', 'Ventas del Mes');
            mostrarMensajeSiNoHayDatos(data.top5, 'graficoTop5', 'Top 5 productos más vendidos del mes');

            // 🥧 Gráfica de pastel
            if (data.pie.some(item => parseFloat(item.total_vendidos) > 0)) {
                resetCanvas("graficoPastel");
                const ctx = document.getElementById("graficoPastel").getContext("2d");
                graficoPastelChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: data.pie.map(item => item.categoria),
                        datasets: [{
                            data: data.pie.map(item => parseInt(item.total_vendidos)),
                            backgroundColor: coloresGenerados
                        }]
                    },
                    options: { responsive: true }
                });

                const resumenPastel = document.createElement("div");
                resumenPastel.classList.add("tabla-resumen");
                let tablaHTML = `
                    <h5>Resumen de Ventas por Categoría:</h5>
                    <table>
                        <thead>
                            <tr>
                                <th>Color</th>
                                <th>Nombre del producto</th>
                                <th>Total vendido</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                let totalVentas = 0;
                data.pie.forEach((item, index) => {
                    const color = coloresGenerados[index];
                    totalVentas += parseFloat(item.total_vendidos);
                    tablaHTML += `
                        <tr>
                            <td><span class="color-box" style="background-color:${color};"></span></td>
                            <td>${item.categoria}</td>
                            <td>${parseFloat(item.total_vendidos).toFixed(0)} unidades</td>
                        </tr>`;
                });
                tablaHTML += `
                        <tr>
                            <td colspan="2" style="text-align: right;"><strong>Total:</strong></td>
                            <td><strong>${totalVentas.toFixed(2)} unidades</strong></td>
                        </tr>
                        </tbody>
                    </table>
                `;
                resumenPastel.innerHTML = tablaHTML;
                document.getElementById("graficoPastel").parentElement.appendChild(resumenPastel);
            } else {
                mostrarMensajeSiNoHayDatos([], 'graficoPastel', 'Ventas por Categoría');
            }

            // 📊 Gráfica de barras
            if (data.bar.length !== 0) {
                resetCanvas("graficoBarras");
                const ctx = document.getElementById("graficoBarras").getContext("2d");
                graficoBarrasChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.bar.map(item => item.categoria),
                        datasets: [{
                            label: "Cantidad en Stock",
                            data: data.bar.map(item => parseInt(item.cantidad)),
                            backgroundColor: data.bar.map(item => mapaColores[item.categoria] || "#cccccc")
                        }]
                    },
                    options: { responsive: true }
                });

                const resumenBarras = document.createElement("div");
                resumenBarras.classList.add("tabla-resumen");
                let tablaStockHTML = `
                    <h5>Stock por Producto:</h5>
                    <table>
                        <thead>
                            <tr>
                                <th>Color</th>
                                <th>Nombre del producto</th>
                                <th>Cantidad en stock</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                let totalStock = 0;
                data.bar.forEach(item => {
                    const color = mapaColores[item.categoria] || "#cccccc";
                    totalStock += parseInt(item.cantidad);
                    tablaStockHTML += `
                        <tr>
                            <td><span class="color-box" style="background-color:${color};"></span></td>
                            <td>${item.categoria}</td>
                            <td>${item.cantidad} unidades</td>
                        </tr>`;
                });
                tablaStockHTML += `
                        <tr>
                            <td colspan="2" style="text-align: right;"><strong>Total:</strong></td>
                            <td><strong>${totalStock} unidades</strong></td>
                        </tr>
                        </tbody>
                    </table>
                `;
                resumenBarras.innerHTML = tablaStockHTML;
                document.getElementById("graficoBarras").parentElement.appendChild(resumenBarras);
            }

            // 📈 Gráfica de línea
            if (data.line.length !== 0) {
                resetCanvas("graficoLineas");
                const ctx = document.getElementById("graficoLineas").getContext("2d");

                function obtenerNombreMes(numeroMes) {
                    const nombresMeses = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"];
                    return nombresMeses[numeroMes - 1];
                }

                graficoLineasChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: data.line.map(item => obtenerNombreMes(item.mes)),
                        datasets: [{
                            label: "Ventas",
                            data: data.line.map(item => parseFloat(item.ventas)),
                            borderColor: "#5733FF",
                            fill: false
                        }]
                    },
                    options: { responsive: true }
                });

                const resumenLineas = document.createElement("div");
                resumenLineas.classList.add("tabla-resumen");
                let tablaLineasHTML = `
                    <h5>Ventas por Mes:</h5>
                    <table>
                        <thead>
                            <tr>
                                <th>Mes</th>
                                <th>Cantidad Vendida</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                let totalVentasMes = 0;
                data.line.forEach(item => {
                    const mes = obtenerNombreMes(item.mes);
                    totalVentasMes += parseFloat(item.ventas);
                    tablaLineasHTML += `
                        <tr>
                            <td>${mes}</td>
                            <td>${parseFloat(item.ventas).toFixed(2)} ventas</td>
                        </tr>`;
                });
                tablaLineasHTML += `
                        <tr>
                            <td style="text-align: right;"><strong>Total:</strong></td>
                            <td><strong>${totalVentasMes.toFixed(2)} ventas</strong></td>
                        </tr>
                        </tbody>
                    </table>
                `;
                resumenLineas.innerHTML = tablaLineasHTML;
                document.getElementById("graficoLineas").parentElement.appendChild(resumenLineas);
            }

            // 🏆 Gráfica Top 5 Productos del Mes
            if (data.top5 && data.top5.length > 0) {
                resetCanvas("graficoTop5");
                const ctx = document.getElementById("graficoTop5").getContext("2d");

                const labels = data.top5.map(item => item.nombre_producto);
                const valores = data.top5.map(item => item.total_vendido);
                const colores = generarColores(data.top5.length);

                new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: "Unidades Vendidas",
                            data: valores,
                            backgroundColor: colores
                        }]
                    },
                    options: {
                        responsive: true
                    }
                });

                const resumenTop5 = document.createElement("div");
                resumenTop5.classList.add("tabla-resumen");
                let tablaHTML = `
                    <h5>Resumen: Top 5 productos más vendidos del mes</h5>
                    <table>
                        <thead>
                            <tr>
                                <th>Color</th>
                                <th>Producto</th>
                                <th>Cantidad vendida</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                let total = 0;
                data.top5.forEach((item, index) => {
                    total += parseInt(item.total_vendido);
                    tablaHTML += `
                        <tr>
                            <td><span class="color-box" style="background-color:${colores[index]}"></span></td>
                            <td>${item.nombre_producto}</td>
                            <td>${item.total_vendido} unidades</td>
                        </tr>
                    `;
                });
                tablaHTML += `
                        <tr>
                            <td colspan="2" style="text-align: right;"><strong>Total:</strong></td>
                            <td><strong>${total} unidades</strong></td>
                        </tr>
                    </tbody>
                </table>`;
                resumenTop5.innerHTML = tablaHTML;
                document.getElementById("graficoTop5").parentElement.appendChild(resumenTop5);
            } else {
                mostrarMensajeSiNoHayDatos([], 'graficoTop5', 'Top 5 productos más vendidos del mes');
            }
        })
        .catch(error => console.error("❌ Error al obtener datos para gráficos:", error));
}

function mostrarMensajeSiNoHayDatos(datos, canvasId, titulo) {
    const canvas = document.getElementById(canvasId);
    const contenedor = canvas.parentElement;
    contenedor.innerHTML = '';
    if (!datos || datos.length === 0) {
        contenedor.innerHTML = `
           <div style="text-align:center; padding: 50px; background-color: #f9f9f9; border-radius: 10px; color: #555;">
            <i class="bi bi-exclamation-circle" style="font-size: 40px; color: #b04121;"></i>
            <p style="margin-top: 10px; font-weight: bold;">No hay registros disponibles para ${titulo}</p>
        </div>`;
    } else {
        contenedor.innerHTML = `<h3>${titulo}</h3><canvas id="${canvasId}"></canvas>`;
    }
}

// 🔹 Descargar como PDF
document.getElementById("descargarGraficas").addEventListener("click", () => {
    document.querySelectorAll('.tabla-resumen').forEach(el => el.style.display = 'block');
    const botonDescarga = document.getElementById("descargarGraficas");
    botonDescarga.style.display = 'none';

    const contenedor = document.getElementById("contenedorGraficasPDF");
    html2canvas(contenedor, { scale: 2 }).then(canvas => {
        const imgData = canvas.toDataURL("image/png");
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
            orientation: 'portrait',
            unit: 'px',
            format: [canvas.width, canvas.height]
        });
        pdf.addImage(imgData, 'PNG', 0, 0, canvas.width, canvas.height);
        pdf.save("Tablero de control.pdf");

        document.querySelectorAll('.tabla-resumen').forEach(el => el.style.display = 'none');
        botonDescarga.style.display = 'block';
    });
});

// 🔹 Ejecutar todo al cargar
document.addEventListener('DOMContentLoaded', function () {
    actualizarEstadisticas();
    generarGraficas();
    setInterval(actualizarEstadisticas, 300000);
    setInterval(generarGraficas, 300000);
});
