// Variables globales y selectores
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const formDetalleVenta = document.querySelector("#formEditDetalleVenta");
const API = new Api();

const selectProducto = document.querySelector("#t_producto_id_producto");
const selectVenta = document.querySelector("#t_venta_id_venta");
const inputCantidad = document.querySelector("#cantidad_det_venta");
const inputPrecio = document.querySelector("#precio_det_venta");
const inputDescuento = document.querySelector("#descuento_aplicado");
const inputPrecioFinal = document.querySelector("#precio_final");

// Configuración de eventos
btnCancelar.addEventListener("click", function () {
    window.location.href = URL + "detalleventa";
});
document.addEventListener("DOMContentLoaded", inicializarPagina);
formDetalleVenta.addEventListener("submit", guardarDetalleVenta);

// Inicialización
function inicializarPagina() {
    obtenerDetalleVenta();
}

// Guardar un detalle de venta actualizado
function guardarDetalleVenta(event) {
    event.preventDefault();
    const formData = new FormData(formDetalleVenta);
    
    // Si el select está vacío (no modificado), usa el valor oculto
    if (!formData.get('t_venta_id_venta')) {
        formData.append('t_venta_id_venta', document.querySelector("#hidden_venta_id").value);
    }

    // Calcular precio final por seguridad antes de enviar
    calcularPrecioFinal();

    API.post("detalleventa/updateDetalleVenta", formData)
        .then((data) => {
            if (data.success) {
                Swal.fire({
                    icon: "success",
                    text: data.msg
                }).then(() => {
                    window.location.href = URL + "detalleventa";
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.msg
                });
            }
        })
        .catch((e) => {
            console.error("Error actualizando datos:", e);
        });
}

// Obtener detalle específico
function obtenerDetalleVenta() {
    const urlParams = new URLSearchParams(window.location.search);
    const id = urlParams.get('id');
    if (!id) {
        Swal.fire({
            icon: "error",
            text: "No se proporcionó el ID del detalle."
        });
        return;
    }

    API.get(`detalleventa/getDetalleVentaById?cod_det_venta=${id}`)
        .then((data) => {
            if (data.success) {
                mostrarDatosForm(data.records[0]);
            } else {
                Swal.fire({
                    icon: "error",
                    text: data.msg
                });
            }
        })
        .catch((e) => {
            console.error("Error al obtener detalle:", e);
        });
}

// Mostrar datos en el formulario
function mostrarDatosForm(record) {
    const { cod_det_venta, cantidad_det_venta, precio_det_venta, descuento_aplicado, t_producto_id_producto, t_venta_id_venta } = record;
    
    document.querySelector("#cod_det_venta").value = cod_det_venta;
    inputCantidad.value = cantidad_det_venta;
    inputPrecio.value = precio_det_venta;
    inputDescuento.value = descuento_aplicado;

    document.querySelector("#hidden_venta_id").value = t_venta_id_venta; //Nueva integracion
    
    cargarProductos(t_producto_id_producto);
    cargarVentas(t_venta_id_venta);

    calcularPrecioFinal(); // Mostrar precio final inicialmente
}

// Cargar productos
function cargarProductos(productoActual) {
    API.get("detalleventa/getProductos").then((data) => {
        let productos = data.records;
        selectProducto.innerHTML = '<option value="">Seleccione un producto</option>';
        productos.forEach((producto) => {
            let option = document.createElement("option");
            option.value = producto.id_producto;
            option.text = `${producto.id_producto} - ${producto.nombre_producto}`;
            if (producto.id_producto === productoActual) {
                option.selected = true;
            }
            selectProducto.appendChild(option);
        });
    }).catch((error) => {
        console.error("Error cargando productos: ", error);
    });
}

// Cargar ventas
function cargarVentas(ventaActual) {
    API.get("detalleventa/getVentas").then((data) => {
        let ventas = data.records;
        selectVenta.innerHTML = '<option value="">Seleccione una venta</option>';
        ventas.forEach((venta) => {
            let option = document.createElement("option");
            option.value = venta.id_venta;
            option.text = `Venta ID: ${venta.id_venta} - Fecha: ${venta.fecha_venta} - Total: ${venta.total_venta}`;
            if (venta.id_venta === ventaActual) {
                option.selected = true;
            }
            if (venta.isAssociated === 1 || venta.isAssociated === "1") {
                option.disabled = true;
            }
            selectVenta.appendChild(option);
        });
    }).catch((error) => {
        console.error("Error cargando ventas: ", error);
    });
}

// Cálculo dinámico del precio final
function calcularPrecioFinal() {
    const precio = parseFloat(inputPrecio.value) || 0;
    const descuento = parseFloat(inputDescuento.value) || 0;

    if (precio < 0) {
        inputPrecio.setCustomValidity("El precio no puede ser negativo");
        inputPrecioFinal.value = "";
        return;
    } else if (precio > 1000) {
        inputPrecio.setCustomValidity("El precio no puede superar 1000");
        inputPrecioFinal.value = "";
        return;
    } else {
        inputPrecio.setCustomValidity("");
    }

    if (descuento < 0 || descuento > 100) {
        inputDescuento.setCustomValidity("El descuento debe estar entre 0 y 100%");
        inputPrecioFinal.value = "";
        return;
    } else {
        inputDescuento.setCustomValidity("");
    }

    const precioFinal = precio - ((descuento / 100) * precio);
    inputPrecioFinal.value = precioFinal >= 0 ? precioFinal.toFixed(2) : "0.00";
}

// Eventos para recalcular precio final
inputPrecio.addEventListener("input", calcularPrecioFinal);
inputDescuento.addEventListener("input", calcularPrecioFinal);
