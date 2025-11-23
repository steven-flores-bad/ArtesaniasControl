const formDetalleVenta = document.querySelector("#formDetalleVenta");
document.addEventListener("DOMContentLoaded", () => {
    const btnNew = document.querySelector("#btnAgregar");
    const btnCancelar = document.querySelector("#btnCancelar");
    const btnAgregarProducto = document.querySelector("#btnAgregarProducto");

    inicializarPagina();

////////////////////////////////////////////////////////////
    //probando el error
    /*if (params.get("modo") === "agregar") {
        agregarDetalleVenta();
    }*/
////////////////////////////////////////////////////////////

    if (btnNew) btnNew.addEventListener("click", agregarDetalleVenta);
    if (btnCancelar) btnCancelar.addEventListener("click", cancelarDetalleVenta);
    if (btnAgregarProducto) btnAgregarProducto.addEventListener("click", agregarProducto);
    if (formDetalleVenta) formDetalleVenta.addEventListener("submit", guardarDetalleVenta);
});
///////////Variables globales y selectores//////////
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const contentTable = document.querySelector("#contentTable tbody");
const productosContainer = document.querySelector("#productos-container");
const API = new Api();
////////////////////////////////

// Inicialización
function inicializarPagina() {
    cargarDatos();
    cargarProductos();
    cargarClientes();
    cargarEmpleados();

    // Si la URL contiene ?modo=agregar, mostrar el formulario
    const params = new URLSearchParams(window.location.search);
    if (params.get("modo") === "agregar") {
        agregarDetalleVenta();
    }
    ///////////////////////////////////////////////////////////////////////
        /*// 📌 NUEVO: asignar ID de venta si viene en la URL (?id=XX)
        const idVenta = params.get("id");
        if (idVenta) {
            const ventaInput = document.getElementById("t_venta_id_venta");
            if (ventaInput) {
                ventaInput.value = idVenta;
                console.log("ID de venta asignado:", idVenta);
            }
        }*/
    ///////////////////////////////////////////////////////////////////////////////////

    $(document).on('select2:selecting', "select[name='t_producto_id_producto[]']", function (e) {
        const nuevoValor = e.params.args.data.id;
        const selects = document.querySelectorAll("select[name='t_producto_id_producto[]']");
        let repite = false;
    
        selects.forEach((select) => {
            if (select !== this && select.value === nuevoValor) {
                repite = true;
            }
        });
        if (repite) {
            e.preventDefault(); //BLOQUEA la selección
            Swal.fire({
                icon: "warning",
                title: "Producto ya seleccionado",
                text: "No puedes seleccionar el mismo producto en más de un campo.",
            });
        }
    });
}

// Mostrar formulario
function agregarDetalleVenta() {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    limpiarForm();
}

// Cancelar formulario
function cancelarDetalleVenta() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
}

// Cargar tabla
function cargarDatos() {
    API.get("detalleventa/getAllDetalleVentas")
        .then((data) => crearTabla(data.records))
        .catch((e) => console.error(`Error cargando detalles de venta: ${e}`));
}

// //Crear tabla cambios en botones con permisos en los botones////////////////////////////////////////////////
function crearTabla(records) {
    let html = "";

    records.forEach((item, index) => {
        html += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.cod_det_venta}</td>
                <td>${item.cantidad_det_venta}</td>
                <td>$${item.precio_det_venta}</td>
                <td>${item.descuento_aplicado}%</td>
                <td>${item.producto}</td>
                <td>${item.t_venta_id_venta}</td>
                <td>
                    <!-- Botón editar con permisos -->
                    <button type="button" class="btn btn-primary"
                        onclick="${userTipo === 'Administrador' ? 
                            `window.location.href='${URL}detalleventa/edit?id=${item.cod_det_venta}'` : 
                            `verificarYEditar(${item.cod_det_venta})`}">
                        <i class="bi bi-pencil-square"></i>
                    </button>

                    <!-- Botón eliminar con permisos -->
                    <button type="button" class="btn btn-danger"
                        onclick="${userTipo === 'Administrador' ? 
                            `eliminarDetalleVenta(${item.cod_det_venta})` : 
                            `verificarYEliminar(${item.cod_det_venta})`}">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    if ($.fn.dataTable.isDataTable("#contentTable")) {
        $('#contentTable').DataTable().destroy();
    }
    contentTable.innerHTML = html;
    new DataTable("#contentTable", {
        language: {
            info: "Mostrando página _PAGE_ de _PAGES_",
            infoEmpty: "No hay registros disponibles",
            infoFiltered: "(Filtrar de _MAX_ registros totales)",
            search: "Buscar:",
            lengthMenu: "Mostrar _MENU_ registros por página",
            zeroRecords: "No se encontraron resultados",
        },
    });
}

//////////////////////////////////////////////////////////////////////////////////////////////
// Función para bloquear acciones de usuarios no administradores
function bloquearAccion(accion) {
    Swal.fire({
        icon: "error",
        title: "Acceso Denegado",
        text: `No tienes permisos para ${accion} detalles de venta.`
    });
}

// Guardar múltiples detalles de venta
function guardarDetalleVenta(event) {
    event.preventDefault();

    const fecha = document.querySelector("#fecha_venta").value;
    const total = document.querySelector("#total_venta").value;
    const cliente = document.querySelector("#t_cliente_id_cliente").value;
    const empleado = document.querySelector("#t_empleado_id_empleado").value;

    const detalles = [];
    const detalleItems = productosContainer.querySelectorAll(".producto-item");
    const productosSeleccionados = [];

    detalleItems.forEach((item) => {
        const producto = item.querySelector("select[name='t_producto_id_producto[]']").value;
        const cantidad = item.querySelector("input[name='cantidad_det_venta[]']").value;
        const precio = item.querySelector("input[name='precio_det_venta[]']").value;
        const descuento = item.querySelector("input[name='descuento_aplicado[]']").value || 0;

        if (producto && cantidad && precio) {
            // Validar duplicados
            if (productosSeleccionados.includes(producto)) {
                Swal.fire({
                    icon: "error",
                    text: "No puede seleccionar el mismo producto más de una vez.",
                });
                return;
            }
            productosSeleccionados.push(producto);

            detalles.push({
                t_producto_id_producto: producto,
                cantidad_det_venta: cantidad,
                precio_det_venta: precio,
                descuento_aplicado: descuento,
            });
        }
    });

    if (detalles.length === 0) {
        Swal.fire({
            icon: "error",
            text: "Debe agregar al menos un detalle para guardar.",
        });
        return;
    }

    const formData = new FormData();
    formData.append("fecha_venta", fecha);
    formData.append("total_venta", total);
    formData.append("t_cliente_id_cliente", cliente);
    formData.append("t_empleado_id_empleado", empleado);
    formData.append("detalles", JSON.stringify(detalles));

    API.post("detalleventa/save", formData)
        .then((data) => {
            if (data.success) {
                Swal.fire({
                    icon: "success",
                    text: data.msg,
                }).then(() => {
                    cancelarDetalleVenta();
                    cargarDatos();
                });
            } else {
                Swal.fire({
                    icon: "error",
                    text: data.msg,
                });
            }
        })
        .catch((e) => {
            console.error("Error al guardar venta + detalle", e);
        });
}

// Agregar producto dinámico
function agregarProducto() {
    const baseProducto = document.querySelector(".producto-item");

    // 1. Eliminar cualquier instancia previa de Select2
    const selectBase = baseProducto.querySelector("select[name='t_producto_id_producto[]']");
    $(selectBase).select2('destroy');

    const nuevoProducto = baseProducto.cloneNode(true);

    const selectNuevo = nuevoProducto.querySelector("select[name='t_producto_id_producto[]']");
    selectNuevo.innerHTML = '<option value="">Seleccione un producto</option>';
    nuevoProducto.querySelector("input[name='cantidad_det_venta[]']").value = "";
    nuevoProducto.querySelector("input[name='precio_det_venta[]']").value = "";
    nuevoProducto.querySelector("input[name='descuento_aplicado[]']").value = "";
    nuevoProducto.querySelector("input[name='cantidad_det_venta[]']").addEventListener("input", actualizarTotalVenta);
    nuevoProducto.querySelector("input[name='precio_det_venta[]']").addEventListener("input", actualizarTotalVenta);
    nuevoProducto.querySelector("input[name='descuento_aplicado[]']").addEventListener("input", actualizarTotalVenta);

    productosContainer.appendChild(nuevoProducto);

    // Cargar productos SOLO para este select
    API.get("detalleventa/getProductos")
        .then((data) => {
            const productos = data.records;
            productos.forEach((producto) => {
                const option = document.createElement("option");
                option.value = producto.id_producto;
                option.text = `${producto.id_producto} - ${producto.nombre_producto}`;
                selectNuevo.appendChild(option);
            });

            ///////Codigo relacionado con select2/////////
            $(selectNuevo).select2({
                placeholder: "Seleccione un producto",
                width: '100%',
                language: {
                    noResults: function() {
                        return "No se encontraron resultados";
                    },
                    searching: function() {
                        return "Buscando...";
                    }
                }
            });

            const btnEliminar = nuevoProducto.querySelector(".remove-producto");
            btnEliminar.addEventListener("click", () => {
                nuevoProducto.remove();
                actualizarOpcionesProductos();
                actualizarTotalVenta(); // recalcular al eliminar
            });

            actualizarOpcionesProductos();
        })
        .catch((error) => console.error("Error cargando productos: ", error));

    // 8. Volver a aplicar Select2 al base original (si es necesario seguir usando)
    $(selectBase).select2({
        placeholder: "Seleccione un producto",
        width: '100%',
        language: {
            noResults: function() {
                return "No se encontraron resultados";
            },
            searching: function() {
                return "Buscando...";
            }
        }
    });
}
function actualizarTotalVenta() {
    let total = 0;

    const items = productosContainer.querySelectorAll(".producto-item");
    items.forEach((item) => {
        const cantidad = parseFloat(item.querySelector("input[name='cantidad_det_venta[]']").value) || 0;
        const precio = parseFloat(item.querySelector("input[name='precio_det_venta[]']").value) || 0;
        const descuento = parseFloat(item.querySelector("input[name='descuento_aplicado[]']").value) || 0;
        const subtotal = cantidad * precio * (1 - (descuento / 100)); //Formula para sacar el total
        total += subtotal;
    });

    const totalField = document.querySelector("#total_venta");
    if (totalField) {
        totalField.value = total.toFixed(2);
    }
}
////////////////////////////////////////////////

// Limpiar formulario
function limpiarForm() {
    formDetalleVenta.reset();
    document.querySelector("#cod_det_venta").value = "";

    const productos = productosContainer.querySelectorAll(".producto-item");
    productos.forEach((producto, index) => {
        if (index > 0) {
            producto.remove();
        } else {
            producto.querySelector("select[name='t_producto_id_producto[]']").value = "";
            producto.querySelector("input[name='cantidad_det_venta[]']").value = "";
            producto.querySelector("input[name='precio_det_venta[]']").value = "";
            producto.querySelector("input[name='descuento_aplicado[]']").value = "";
            document.querySelector("input[name='cantidad_det_venta[]']").addEventListener("input", actualizarTotalVenta);
            document.querySelector("input[name='precio_det_venta[]']").addEventListener("input", actualizarTotalVenta);
            document.querySelector("input[name='descuento_aplicado[]']").addEventListener("input", actualizarTotalVenta);
        }
    });
}

// Cargar productos
function cargarProductos() {
    API.get("detalleventa/getProductos")
        .then((data) => {
            const productos = data.records;
            productosContainer.querySelectorAll("select[name='t_producto_id_producto[]']").forEach((select) => {
                select.innerHTML = '<option value="">Seleccione un producto</option>';
                productos.forEach((producto) => {
                    const option = document.createElement("option");
                    option.value = producto.id_producto;
                    option.text = `${producto.id_producto} - ${producto.nombre_producto}`;
                    select.appendChild(option);
                });
                ///////Implementacion para select2///////
                $(select).select2({
                    placeholder: "Seleccione un producto",
                    width: '100%',
                    language: {
                        noResults: function() {
                            return "No se encontraron resultados";
                        },
                        searching: function() {
                            return "Buscando...";
                        }
                    }
                    
                });
            });
        })
        .catch((error) => console.error("Error cargando productos: ", error));
}

// Cargar lista de clientes para el select
function cargarClientes() {
    API.get("venta/getClientes").then((data) => {
        let clientes = data.records;
        const select = document.querySelector("#t_cliente_id_cliente");
        if (select) {
            select.innerHTML = '<option value="">Seleccione un cliente</option>';
            clientes.forEach((cliente) => {
                let option = document.createElement("option");
                option.value = cliente.id_cliente;
                option.text = `${cliente.id_cliente} - ${cliente.nombre_cliente}`;
                select.appendChild(option);
            });
            //Integrar Select2 con buscador
            $(select).select2({
                placeholder: "Seleccione un cliente",
                width: '100%',
                allowClear: true,
                language: {
                    noResults: function() {
                        return "No se encontraron resultados";
                    },
                    searching: function() {
                        return "Buscando...";
                    }
                }
                
            });
        }
    }).catch((error) => {
        console.error("Error cargando clientes: ", error);
    });
}

// Cargar lista de empleados para el select
function cargarEmpleados() {
    API.get("venta/getEmpleados").then((data) => {
        let empleados = data.records;
        const select = document.querySelector("#t_empleado_id_empleado");
        if (select) {
            select.innerHTML = '<option value="">Seleccione un empleado</option>';
            empleados.forEach((empleado) => {
                let option = document.createElement("option");
                option.value = empleado.id_empleado;
                option.text = `${empleado.id_empleado} - ${empleado.nombre_empleado}`;
                select.appendChild(option);
            });
            //Integrar Select2 con buscador
            $(select).select2({
                placeholder: "Seleccione un empleado",
                width: '100%',
                language: {
                    noResults: function() {
                        return "No se encontraron resultados";
                    },
                    searching: function() {
                        return "Buscando...";
                    }
                }
            });
        }
    }).catch((error) => {
        console.error("Error cargando empleados: ", error);
    });
}
// Eliminar un detalle de venta
function eliminarDetalleVenta(id) {
    Swal.fire({
        title: "¿Está seguro de eliminar el registro?",
        showDenyButton: true,
        confirmButtonText: "Sí",
        denyButtonText: "No",
    }).then((resultado) => {
        if (resultado.isConfirmed) {
            API.get(`detalleventa/deleteDetalleVenta?id=${id}`)
                .then((data) => {
                    if (data.success) {
                        Swal.fire({
                            icon: "success",
                            text: data.msg,
                        }).then(() => location.reload());
                    } else {
                        Swal.fire({
                            icon: "error",
                            text: data.msg,
                        });
                    }
                })
                .catch((e) => console.error("Error eliminando detalle:", e));
        }
    });
}

///////////////////////////////////////////////////////////////////////////////////////////////
//agregar permisos 
function verificarYEditar(id) {
    API.get(`detalleventa/verificarPermiso?modulo=detalleventa&id_registro=${id}&accion=editar`)
        .then((res) => {
            if (res.autorizado) {
                window.location.href = `${URL}detalleventa/edit?id=${id}`;
            } else {
                bloquearAccion("editar", id);
            }
        })
        .catch((error) => {
            console.error("Error al verificar permiso de edición:", error);
        });
}

function verificarYEliminar(id) {
    API.get(`detalleventa/verificarPermiso?modulo=detalleventa&id_registro=${id}&accion=eliminar`).then(res => {
        if (res.autorizado) eliminarDetalleVenta(id);
        else bloquearAccion('eliminar', id);
    });
}

function bloquearAccion(accion, idRegistro) {
    Swal.fire({
        title: "¿Qué tipo de permiso deseas solicitar?",
        input: "radio",
        inputOptions: {
            'único': 'Solo para este registro',
            'todos': 'Para todos los registros del módulo'
        },
        inputValidator: (value) => {
            if (!value) return "Debes seleccionar una opción";
        },
        showCancelButton: true,
        confirmButtonText: "Solicitar permiso",
        cancelButtonText: "Cancelar"
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append("modulo", "detalleventa");
            formData.append("accion", accion);
            formData.append("id_registro", result.value === 'único' ? idRegistro : '');

            API.post("detalleventa/solicitarPermiso", formData).then((data) => {
                Swal.fire("Solicitud enviada", data.msg, "success");
            });
        }
    });
}
///////////////////////////////////////////////////////////////////////////////////////////////

////BOTON DE AYUDA//
document.addEventListener("DOMContentLoaded", () => {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", () => {
            Swal.fire({
                title: 'Ayuda - Funcionamiento de Detalle y Venta General',
                html: `
                <div style="text-align: left; font-size: 17px;">
                    <h5><strong>🧾 DETALLE DE VENTAS</strong></h5>
                    <p><strong>• Producto:</strong> Selecciona el producto que se va a vender.<br>
                    <em>Ejemplo: Camisa artesanal, Jarrón de barro.</em></p>

                    <p><strong>• Cantidad:</strong> Indica cuántas unidades del producto se venderán.<br>
                    <em>Ejemplo: 3</em></p>

                    <p><strong>• Precio:</strong> Precio por unidad del producto.<br>
                    <em>Ejemplo: 12.00</em></p>

                    <p><strong>• Descuento (%):</strong> Porcentaje de descuento si aplica.<br>
                    <em>Ejemplo: 10 (10% de descuento)</em></p>

                    <p><strong>• Eliminar producto:</strong> Elimina el producto si fue ingresado por error.</p>

                    <hr>

                    <h5><strong>🧾 VENTA GENERAL</strong></h5>
                    <p><strong>• Fecha de Venta:</strong> Día de la venta.<br>
                    <em>Ejemplo: 29/05/2025</em></p>

                    <p><strong>• Total Venta:</strong> Total a pagar calculado automáticamente.<br>
                    <em>Ejemplo: 32.40</em></p>

                    <p><strong>• Cliente (opcional):</strong> Cliente asociado a la venta.<br>
                    <em>Ejemplo: Pedro López</em></p>

                    <p><strong>• Empleado:</strong> Persona que realiza la venta.<br>
                    <em>Ejemplo: Lilian Yolanda</em></p>

                    <h6><strong>📌 Botones</strong></h6>
                    <p><strong>• Agregar Producto:</strong> Añade otro producto al detalle de venta.<br>
                    <em>Ejemplo: Agregar una pulsera tras una camisa.</em></p>

                    <p><strong>• Guardar:</strong> Guarda la venta con todos sus detalles.</p>

                    <p><strong>• Cancelar:</strong> Cierra el formulario sin guardar.</p>
                </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 750
            });
        });
    }
});
