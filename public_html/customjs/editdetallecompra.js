// Variables globales y selectores
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const formDetalleCompra = document.querySelector("#formEditDetalleCompra");
const API = new Api();

const selectProducto = document.querySelector("#t_producto_id_producto");
const selectCompra = document.querySelector("#t_compra_id_compra");

// Configuración de eventos
btnCancelar.addEventListener("click", function () {
    window.location.href = URL + "detallecompras";
});
/////////////////////////////////////////////////////////////////
function inicializarPagina()
{
    obtenerDetalleCompra();
}
document.addEventListener("DOMContentLoaded", inicializarPagina);
//////////////////////////////////////////////////////////////////

formDetalleCompra.addEventListener("submit", guardarDetalleCompra);

// Ocultar formulario y mostrar el listado y botón "Regresar"
btnCancelar.addEventListener("click", function () {
    window.location.href = URL + "detallecompras";
});

// Guardar un detalle de compra actualizado
function guardarDetalleCompra(event) {
    event.preventDefault();
    const formData = new FormData(formDetalleCompra);
    // Si el select de compra está vacío (no modificado), enviamos el valor oculto
    if (!formData.get('t_compra_id_compra')) {
        formData.append('t_compra_id_compra', document.querySelector("#hidden_compra_id").value);
    }

    // Debug para ver que los datos están correctos
    for (let [key, value] of formData.entries()) {
        console.log(key, value);
    }
    API.post("detallecompras/updateDetalleCompra",formData)
        .then((data) => {
            if (data.success) {
                Swal.fire({
                    icon: "success",
                    text: data.msg
                }).then(() => {
                    window.location.href = URL + "detallecompras";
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

// Función para obtener un detalle de compra específico
function obtenerDetalleCompra() {
    const urlParams = new URLSearchParams(window.location.search);
    const id = urlParams.get('id');
    if (!id) {
        Swal.fire({
            icon: "error",
            text: "No se proporcionó el ID del detalle."
        });
        return;
    }

    API.get(`detallecompras/getOneDetallecompra?id=${id}`).then((data) => {
        if (data.success) {
            mostrarDatosForm(data.records[0]);
        } else {
            Swal.fire({
                icon: "error",
                text: data.msg
            });
        }
    }).catch((e) => {
        console.error("Error al obtener detalle:", e);
    });
}

// Mostrar los datos de un detalle de compra en el formulario
function mostrarDatosForm(record)
{
    const { cod_det_compra, cantidad_det_compra, precio_det_compra, t_producto_id_producto, t_compra_id_compra } = record;
    document.querySelector("#cantidad_det_compra").value = cantidad_det_compra;
    document.querySelector("#precio_det_compra").value = precio_det_compra;
    document.querySelector("#hidden_compra_id").value = t_compra_id_compra;
    document.querySelector("#cod_det_compra").value = cod_det_compra;

    // Cargar productos y compras con el valor actual seleccionado
    cargarProductos(t_producto_id_producto);
    cargarCompras(t_compra_id_compra);
}

// Cargar productos en el campo select y marcar el actual
function cargarProductos(productoActual) {
    API.get("productos/getAll").then((data) => {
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

// Cargar compras en el campo select y marcar la actual
function cargarCompras(compraActual) {
    API.get("detallecompras/getComprasWithAssociationStatus").then((data) => {
        let compras = data.records;
        selectCompra.innerHTML = '<option value="">Seleccione una compra</option>';
        compras.forEach((compra) => {
            let option = document.createElement("option");
            option.value = compra.id_compra;
            option.text = `Compra ID: ${compra.id_compra} - Fecha: ${compra.fecha_compra} - Total: ${compra.total_compra}`;

            if (compra.id_compra === compraActual) {
                option.selected = true;
            }

            if (compra.isAssociated === 1 || compra.isAssociated === "1") {
                option.disabled = true;
            }

            selectCompra.appendChild(option);
        });
    }).catch((error) => {
        console.error("Error cargando compras: ", error);
    });
}
