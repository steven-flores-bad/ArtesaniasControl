const formDetalleCompra = document.querySelector("#formDetalleCompra");
document.addEventListener("DOMContentLoaded", () => {
    const btnNew = document.querySelector("#btnAgregar");
    const btnCancelar = document.querySelector("#btnCancelar");
    const btnAgregarProducto = document.querySelector("#btnAgregarProducto");


    inicializarPagina();

    if (btnNew) btnNew.addEventListener("click", agregarDetalleCompra);
    if (btnCancelar) btnCancelar.addEventListener("click", cancelarDetalleCompra);
    if (btnAgregarProducto) btnAgregarProducto.addEventListener("click", agregarProducto);
    if (formDetalleCompra) formDetalleCompra.addEventListener("submit", guardarDetalleCompra);
});
// Variables globales que no dependen del DOM
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const contentTable = document.querySelector("#contentTable tbody");
const productosContainer = document.querySelector("#productos-container");
const API = new Api();


// Inicializar la página
function inicializarPagina() {
    cargarDatos();
    cargarProductos();
    cargarProveedores(); // agregado
    cargarEmpleados();   // agregado

    // Si la URL contiene ?modo=agregar mostrar el formulario
    const params = new URLSearchParams(window.location.search);
    if (params.get("modo") === "agregar") {
        agregarDetalleCompra();
    }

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

// Mostrar formulario y ocultar el listado
function agregarDetalleCompra() {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    limpiarForm();
}

// Ocultar formulario y mostrar el listado
function cancelarDetalleCompra() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
}

// Cargar lista de detalles de compra
function cargarDatos() {
    API.get("detallecompras/getAll")
        .then((data) => crearTabla(data.records))
        .catch((e) => console.error(`Error cargando detalles de compra: ${e}`));
}

// Crear la tabla de detalles de compra
function crearTabla(records) {
    let html = "";
    records.forEach((item, index) => {
        html += `
            <tr>
                <td>${index + 1}</td>
                 <td>${item.cod_det_compra}</td>
                <td>${item.cantidad_det_compra}</td>
                <td>${item.precio_det_compra}</td>
                <td>${item.t_producto_id_producto} - ${item.nombre_producto}</td>
                <td>${item.t_compra_id_compra}</td>
                <td>
                  <!-- Botón Editar -->
                    <button type="button" class="btn btn-primary"
                        onclick="${userTipo === 'Administrador' 
                            ? `window.location.href='${URL}detallecompras/edit?id=${item.cod_det_compra}'` 
                            : `verificarYEditar(${item.cod_det_compra})`}">
                        <i class="bi bi-pencil-square"></i>
                    </button>

                    <!-- Botón Eliminar -->
                    <button type="button" class="btn btn-danger"
                        onclick="${userTipo === 'Administrador' 
                            ? `eliminarDetalleCompra(${item.cod_det_compra})` 
                            : `verificarYEliminar(${item.cod_det_compra})`}">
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

// Guardar múltiples detalles de compra
function guardarDetalleCompra(event) {
    event.preventDefault();

    const fecha = document.querySelector("#fecha_compra").value;
    const total = document.querySelector("#total_compra").value;
    const proveedor = document.querySelector("#t_proveedor_id_proveedor").value;
    const empleado = document.querySelector("#t_empleado_id_empleado").value;

    const detalles = [];
    const detalleItems = productosContainer.querySelectorAll(".producto-item");
    const productosSeleccionados = [];

    detalleItems.forEach((item) => {
        const producto = item.querySelector("select[name='t_producto_id_producto[]']").value;
        const cantidad = item.querySelector("input[name='cantidad_det_compra[]']").value;
        const precio = item.querySelector("input[name='precio_det_compra[]']").value;

        if (producto && cantidad && precio) {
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
                cantidad_det_compra: cantidad,
                precio_det_compra: precio,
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
    formData.append("fecha_compra", fecha);
    formData.append("total_compra", total);
    formData.append("t_proveedor_id_proveedor", proveedor);
    formData.append("t_empleado_id_empleado", empleado);
    formData.append("detalles", JSON.stringify(detalles));

    API.post("detallecompras/save", formData)
        .then((data) => {
            if (data.success) {
                Swal.fire({
                    icon: "success",
                    text: data.msg,
                }).then(() => {
                    cancelarDetalleCompra();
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
            console.error("Error al guardar compra + detalles:", e);
        });
}


function agregarProducto() {
    const baseProducto = document.querySelector(".producto-item");

    // 1. Eliminar cualquier instancia previa de Select2
    const selectBase = baseProducto.querySelector("select[name='t_producto_id_producto[]']");
    $(selectBase).select2('destroy');

    const nuevoProducto = baseProducto.cloneNode(true);

    const selectNuevo = nuevoProducto.querySelector("select[name='t_producto_id_producto[]']");
    selectNuevo.innerHTML = '<option value="">Seleccione un producto</option>';
    nuevoProducto.querySelector("input[name='cantidad_det_compra[]']").value = "";
    nuevoProducto.querySelector("input[name='precio_det_compra[]']").value = "";
    nuevoProducto.querySelector("input[name='cantidad_det_compra[]']").addEventListener("input", actualizarTotalCompra);
    nuevoProducto.querySelector("input[name='precio_det_compra[]']").addEventListener("input", actualizarTotalCompra);

    productosContainer.appendChild(nuevoProducto);

    // Cargar productos SOLO para este select
    API.get("productos/getAll")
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
                actualizarTotalCompra(); // recalcular al eliminar
            });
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

function actualizarTotalCompra() {
    let total = 0;

    const items = productosContainer.querySelectorAll(".producto-item");
    items.forEach((item) => {
        const cantidad = parseFloat(item.querySelector("input[name='cantidad_det_compra[]']").value) || 0;
        const precio = parseFloat(item.querySelector("input[name='precio_det_compra[]']").value) || 0;
        total += cantidad * precio;
    });

    const totalField = document.querySelector("#total_compra");
    if (totalField) {
        totalField.value = total.toFixed(2);
    }
}


function limpiarForm() {
    formDetalleCompra.reset();
    document.querySelector("#cod_det_compra").value = "";

    const productos = productosContainer.querySelectorAll(".producto-item");
    productos.forEach((producto, index) => {
        if (index > 0) {
            producto.remove();
        } else {
            producto.querySelector("select[name='t_producto_id_producto[]']").value = "";
            producto.querySelector("input[name='cantidad_det_compra[]']").value = "";
            producto.querySelector("input[name='precio_det_compra[]']").value = "";
            document.querySelector("input[name='cantidad_det_compra[]']").addEventListener("input", actualizarTotalCompra);
            document.querySelector("input[name='precio_det_compra[]']").addEventListener("input", actualizarTotalCompra);
        }
    });
}

// Función para editar un detalle de compra
function editarDetalleCompra(id) {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    API.get(`detallecompras/getOneDetallecompra?id=${id}`)
        .then((data) => {
            if (data.success) {
                mostrarDatosForm(data.records[0]);
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.msg,
                });
            }
        })
        .catch((e) => console.error("Error al cargar detalle:", e));
}

function mostrarDatosForm(record) {
    const { cod_det_compra, cantidad_det_compra, precio_det_compra, t_producto_id_producto } = record;
    document.querySelector("#cod_det_compra").value = cod_det_compra;
    document.querySelector("#cantidad_det_compra").value = cantidad_det_compra;
    document.querySelector("#precio_det_compra").value = precio_det_compra;
    document.querySelector("#t_producto_id_producto").value = t_producto_id_producto;
}

// Cargar productos en todos los selects
function cargarProductos() {
    API.get("productos/getAll")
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

// Cargar proveedores en el campo select (desde detallecompras)
function cargarProveedores() {
    API.get("proveedores/getAll").then((data) => {
        let proveedores = data.records;
        const select = document.querySelector("#t_proveedor_id_proveedor");
        if (select) {
            select.innerHTML = '<option value="">Seleccione un proveedor</option>';
            proveedores.forEach((proveedor) => {
                let option = document.createElement("option");
                option.value = proveedor.id_proveedor;
                option.text = `${proveedor.identificador_unico} - ${proveedor.nombre_proveedor}`;
                select.appendChild(option);
            });
            //Integrar Select2 con buscador
            $(select).select2({
                placeholder: "Seleccione un proveedor",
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
        console.error("Error cargando proveedores: ", error);
    });
}

// Cargar empleados en el campo select (desde detallecompras)
function cargarEmpleados() {
    API.get("compras/get_All").then((data) => {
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


// Eliminar un detalle de compra
function eliminarDetalleCompra(id) {
    Swal.fire({
        title: "¿Está seguro de eliminar el registro?",
        showDenyButton: true,
        confirmButtonText: "Sí",
        denyButtonText: "No",
    }).then((resultado) => {
        if (resultado.isConfirmed) {
            API.get(`detallecompras/deleteDetalleCompra?id=${id}`)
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
//Se agrego para permisos
function verificarYEditar(id) {
    API.get(`detallecompras/verificarPermiso?modulo=detallecompras&accion=editar&id_registro=${id}`)
        .then(res => {
            if (res.autorizado) {
                window.location.href = `${URL}detallecompras/edit?id=${id}`;
            } else {
                bloquearAccion('editar', id);
            }
        });
}

function verificarYEliminar(id) {
    API.get(`detallecompras/verificarPermiso?modulo=detallecompras&accion=eliminar&id_registro=${id}`)
        .then(res => {
            if (res.autorizado) {
                eliminarDetalleCompra(id);
            } else {
                bloquearAccion('eliminar', id);
            }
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
            formData.append("modulo", "detallecompras");
            formData.append("accion", accion);
            formData.append("id_registro", result.value === 'único' ? idRegistro : '');

            API.post("detallecompras/solicitarPermiso", formData).then((data) => {
                Swal.fire("Solicitud enviada", data.msg, "success");
            });
        }
    });
}

//////////BOTON AYUDA////////
document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Cómo llenar el formulario de Compras?',
                html: `
                    <div style="text-align: left; font-size: 17px;">
                        <h5 style="color: #d35400;"><strong>DETALLE COMPRAS</strong></h5>
                        <p><strong>1. Selección de producto por ID y nombre:</strong><br>
                        Permite seleccionar un producto específico desde un listado desplegable. El formato mostrado facilita la identificación rápida por su ID único y nombre.</p>

                        <p><strong>2. Cantidad de unidades a comprar:</strong><br>
                        Ingresar la cantidad de unidades del producto seleccionado.</p>

                        <p><strong>3. Precio Unitario:</strong><br>
                        Ingresar el precio por unidad del producto que se está comprando.</p>

                        <h5 style="color: #d35400;"><strong>COMPRA GENERAL</strong></h5>
                        <p><strong>4. Fecha de ingreso:</strong><br>
                        Permite seleccionar la fecha en que se está realizando la compra. Es obligatorio.</p>

                        <p><strong>5. Total (solo lectura):</strong><br>
                        Campo calculado automáticamente como suma de los subtotales (cantidad × precio unitario). No puede modificarse manualmente.</p>

                        <p><strong>6. Proveedor:</strong><br>
                        Seleccionar al proveedor por ID y nombre desde una lista desplegable.</p>

                        <p><strong>7. Empleado:</strong><br>
                        Asignar la compra a un empleado responsable. También se muestra ID y nombre.</p>

                        <p><strong>8. Agregar más productos:</strong><br>
                        Botón que permite añadir dinámicamente más bloques para seleccionar productos, cantidad y precio, permitiendo múltiples productos en una sola compra.</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 750
            });
        });
    }
}); 
