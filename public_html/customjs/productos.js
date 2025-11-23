// Variables globales y selectores
const btnNew = document.querySelector("#btnAgregar");
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const contentTable = document.querySelector("#contentTable tbody");
const formProducto = document.querySelector("#formProducto");
const imagenProducto = document.querySelector("#foto_producto_file");
const previewImagen = document.querySelector("#previewImagen");
//Cambios para la nueva imagen
const imagenProductoTrasera = document.querySelector("#foto_producto_trasera_file");
const previewImagenTrasera = document.querySelector("#previewImagenTrasera");

// Validar tamaño de imagen frontal (máximo 1MB)
imagenProducto.addEventListener("change", function () {
  const file = this.files[0];
  if (file && file.size > 5 * 1024 * 1024) {
    alert("La imagen frontal no debe superar 5 MB.");
    this.value = "";
    previewImagen.classList.add("d-none");
  }
});

// Validar tamaño de imagen trasera (máximo 1MB)
imagenProductoTrasera.addEventListener("change", function () {
  const file = this.files[0];
  if (file && file.size > 5 * 1024 * 1024) {
    alert("La imagen trasera no debe superar 5 MB.");
    this.value = "";
    previewImagenTrasera.classList.add("d-none");
  }
});

const API = new Api();

// Configuración de eventos
btnNew.addEventListener("click", agregarProducto);
btnCancelar.addEventListener("click", cancelarProducto);

document.addEventListener("DOMContentLoaded", () => {
    cargarDatos();
    cargarLineasProducto();
    cargarProveedores();
});

// Evento para previsualizar la imagen seleccionada
if (imagenProducto) {
    imagenProducto.addEventListener("change", function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImagen.src = e.target.result;
                previewImagen.classList.remove("d-none");
            };
            reader.readAsDataURL(file);
        }
    });
}

// INICIO NUEVO - imagen trasera
if (imagenProductoTrasera) {
    imagenProductoTrasera.addEventListener("change", function (event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImagenTrasera.src = e.target.result;
                previewImagenTrasera.classList.remove("d-none");
            };
            reader.readAsDataURL(file);
        }
    });
}
// FIN NUEVO - imagen trasera
  
formProducto.addEventListener("submit", guardarProducto);

// Mostrar formulario y ocultar el listado y botón "Regresar"
btnAgregar.addEventListener("click", function () {
    contentList.classList.add("d-none");
    contentForm.classList.remove("d-none");
    backButtonContainer.classList.add("d-none"); // Ocultar el botón "Regresar"
});

// Ocultar formulario y mostrar el listado y botón "Regresar"
btnCancelar.addEventListener("click", function () {
    contentForm.classList.add("d-none");
    contentList.classList.remove("d-none");
    backButtonContainer.classList.remove("d-none"); // Mostrar el botón "Regresar"
});

// Funciones
function agregarProducto() {
    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    limpiarForm(); // Llamamos a limpiarForm para limpiar el formulario
}

function cancelarProducto() {
    panelDatos.classList.remove("d-none");
    panelForm.classList.add("d-none");
    cargarDatos(); // Volvemos a cargar la lista después de cancelar
}

// Cargar lista de productos
function cargarDatos() {
    API.get("productos/getAll").then(
        (data) => {
            crearTabla(data.records);
        }
    ).catch(
        (e) => {
            console.error(`Error al cargar productos: ${e}`);
        }
    );
}

// Cargar lista de líneas de producto para el select
function cargarLineasProducto() {
    API.get("tipolinproductos/getAll").then(
        (data) => {
            let html = '<option value="">Seleccione una línea</option>';
            data.records.forEach(item => {
                html += `<option value="${item.cod_tipolinproducto}">${item.nombre_linproducto}</option>`;
            });
            document.querySelector("#t_tipolinproducto_cod_tipolinproducto").innerHTML = html;
        }
    ).catch((e) => console.error(`Error al cargar líneas de producto: ${e}`));
}

// Cargar lista de proveedores para el select
function cargarProveedores() {
    API.get("proveedores/getAll").then(
        (data) => {
            let html = '<option value="">Seleccione un proveedor</option>';
            data.records.forEach(item => {
                html += `<option value="${item.id_proveedor}">${item.nombre_proveedor}</option>`;
            });
            document.querySelector("#t_proveedor_id_proveedor").innerHTML = html;
        }
    ).catch((e) => console.error(`Error al cargar proveedores: ${e}`));
}
///////////////////////////////////////////cambio con permisos//////////////////////////////////////////////////////////////////
// Crear tabla de productos
function crearTabla(records) {
    let html = "";

    // Determina las funciones según el tipo de usuario
    const fnEditar = userTipo === "Administrador" ? "editarProducto" : "verificarYEditar";
    const fnEliminar = userTipo === "Administrador" ? "eliminarProducto" : "verificarYEliminar";

    records.forEach((item, index) => {
        const botones = `
            <button type="button" class="btn btn-primary btn-sm btn-extra-small"
                onclick="${fnEditar}('${item.id_producto}')">
                <i class="bi bi-pencil-square"></i>
            </button>
            <button type="button" class="btn btn-danger btn-sm btn-extra-small"
                onclick="${fnEliminar}('${item.id_producto}')">
                <i class="bi bi-trash"></i>
            </button>
        `;

        html += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.id_producto}</td>
                <td>${item.nombre_producto}</td>
                <td>${item.material_producto}</td>
                <td>${item.proceso_de_fabricacion == "1" ? 'Hecho manualmente' : 'Hecho en fábrica'}</td>
                <td>${item.existencia_producto}</td>
                <td>${item.cod_tipolinproducto}</td>
                <td>${item.nombre_linea}</td>
                <td>${item.identificador_unico}</td>
                <td>${item.nombre_proveedor}</td>
                 <td>
                    <img src="${item.foto_producto ? item.foto_producto : 'public_html/img/no-image.png'}" 
                         alt="Imagen del producto" 
                         class="img-thumbnail"
                         style="width: 60px; height: 60px; object-fit: cover;">
                </td>
                <td>
                    <img src="${item.foto_producto_trasera ? item.foto_producto_trasera : 'public_html/img/no-image.png'}" 
                         alt="Imagen del producto" 
                         class="img-thumbnail"
                         style="width: 60px; height: 60px; object-fit: cover;">
                </td>
                <td class="text-center d-flex justify-content-center gap-2">
                    ${botones}
                </td>
            </tr>
        `;
    });

    contentTable.innerHTML = html;


    function inicializarDataTable() {
        if ($.fn.dataTable.isDataTable('#contentTable')) $('#contentTable').DataTable().destroy();
        new DataTable('#contentTable', {
            language: {
                info: 'Mostrando página _PAGE_ de _PAGES_',
                infoEmpty: 'No hay registros disponibles',
                infoFiltered: '(Filtrar de _MAX_ registros totales)',
                search: "Buscar:",
                lengthMenu: 'Mostrar _MENU_ registros por página',
                zeroRecords: 'No se encontraron resultados',
            }
        });
    }

    $('#saveButton').on('click', function () {
        console.log('Guardando datos...');
        inicializarDataTable();
    });

    $(document).ready(inicializarDataTable);
}
/////////////////////////////////////////////////////////////////////////////////////////////////
// Función para bloquear acciones de usuarios no autorizados
function bloquearAccion(accion) {
    Swal.fire({
        icon: "error",
        title: "Acceso Denegado",
        text: `No tienes permisos para ${accion} productos.`
    });
}
// Guardar un producto incluyendo la imagen
function guardarProducto(event) {
    event.preventDefault();

    const nombreProducto = document.querySelector("#nombre_producto").value.trim();

    // Validar que el nombre solo contenga letras y espacios
    const regex = /^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/;
    if (!regex.test(nombreProducto)) {
        Swal.fire({
            icon: "error",
            title: "Error",
            text: "El nombre del producto solo puede contener letras y espacios."
        });
        return; // Detiene la ejecución si la validación falla
    }

    const formData = new FormData(formProducto);

    // Verificar si se seleccionó una nueva imagen
    if (imagenProducto && imagenProducto.files.length > 0) {
        formData.append("foto_producto", imagenProducto.files[0]); // Nueva imagen
    } else {
        // Mantener la imagen anterior si no se selecciona una nueva
        const fotoActual = document.querySelector("#foto_producto").value;
        formData.append("foto_producto", fotoActual);
    }

    // INICIO NUEVO - imagen trasera
    if (imagenProductoTrasera && imagenProductoTrasera.files.length > 0) {
        formData.append("foto_producto_trasera", imagenProductoTrasera.files[0]);
    } else {
        // Solo enviar la imagen trasera si hay valor (para no reescribir con anterior)se agrego
    const campoTrasera = document.querySelector("#foto_producto_trasera");
    formData.append("foto_producto_trasera", campoTrasera ? campoTrasera.value : "");
        
    }
    // FIN NUEVO - imagen trasera

    // Verificar qué se está enviando
    for (let pair of formData.entries()) {
        console.log(pair[0], pair[1]);
    }
    

    // Hacer el POST con los datos del formulario
    API.post("productos/save", formData).then(
        (data) => {
            if (data.success) {
                cancelarProducto();
                Swal.fire({
                    icon: "success",
                    text: data.msg
                }).then(() => {
                    location.reload(); // Recarga completa del navegador después de mostrar el mensaje de éxito
                });
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.msg
                });
            }
        }
    ).catch(
        (e) => {
            console.error("Error guardando producto:", e);
        }
    );
}



// Limpiar el formulario de producto
function limpiarForm() {
    formProducto.reset();
    document.querySelector("#id_producto").value = "0";
}

// Función para editar un producto
function editarProducto(id) {

    panelDatos.classList.add("d-none");
    panelForm.classList.remove("d-none");
    
    API.get("productos/getOneProducto?id=" + id).then(
        (data) => {
            if (data.success) {
                mostrarDatosForm(data.records[0]);
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: data.msg
                });
            }
        }
    ).catch(
        (e) => {
            console.error("Error:", e);
        }
    );
}

function mostrarDatosForm(record) {
    const { id_producto, nombre_producto, material_producto, proceso_de_fabricacion, existencia_producto, t_tipolinproducto_cod_tipolinproducto, t_proveedor_id_proveedor, foto_producto, foto_producto_trasera} = record;
    document.querySelector("#id_producto").value = id_producto;
    document.querySelector("#nombre_producto").value = nombre_producto;
    document.querySelector("#material_producto").value = material_producto;
    document.querySelector("#proceso_de_fabricacion").value = proceso_de_fabricacion;
    document.querySelector("#existencia_producto").value = existencia_producto;
    document.querySelector("#t_tipolinproducto_cod_tipolinproducto").value = t_tipolinproducto_cod_tipolinproducto;
    document.querySelector("#t_proveedor_id_proveedor").value = t_proveedor_id_proveedor;
    //Se agrego
    document.querySelector("#foto_producto").value = foto_producto;
    document.querySelector("#foto_producto_trasera").value = foto_producto_trasera;

    // Mostrar imagen existente si hay una CAMBIO NECESARIO PARA HACER QUE SE MUESTRA LA FOTO DEL PRODUCTO
    if (foto_producto && foto_producto.trim() !== "") {
        previewImagen.src = foto_producto;
        previewImagen.classList.remove("d-none");
         //Se agrego
        document.querySelector("#btnQuitarFrontal").classList.remove("d-none");
    } else {
        previewImagen.src = "public_html/img/no-image.png";
        previewImagen.classList.remove("d-none");
        //Se agrego
        document.querySelector("#btnQuitarFrontal").classList.add("d-none");
    }

    // INICIO NUEVO - imagen trasera
    if (foto_producto_trasera && foto_producto_trasera.trim() !== "") {
        previewImagenTrasera.src = foto_producto_trasera;
        previewImagenTrasera.classList.remove("d-none");
        //Se agrego
        document.querySelector("#btnQuitarTrasera").classList.remove("d-none");
    } else {
        previewImagenTrasera.src = "public_html/img/no-image.png";
        previewImagenTrasera.classList.remove("d-none");
        //Se agrego
        document.querySelector("#btnQuitarTrasera").classList.add("d-none");
    }
    // FIN NUEVO - imagen trasera
}

// Función para eliminar un producto
function eliminarProducto(id) {
    Swal.fire({
        title: "¿Está seguro de eliminar el registro?",
        showDenyButton: true,
        confirmButtonText: "Sí",
        denyButtonText: "No"
    }).then(
        (resultado) => {
            if (resultado.isConfirmed) {
                API.get("productos/deleteProducto?id=" + id).then(
                    (data) => {
                        if (data.success) {
                            Swal.fire({
                                icon: "success",
                                text: data.msg
                            }).then(() => {
                                location.reload(); // Recarga completa del navegador después de mostrar el mensaje de éxito
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: data.msg
                            });
                        }
                    }
                ).catch(
                    (e) => {
                        console.error("Error:", e);
                    }
                );
            }
        }
    );
}
///////////////////////////////////////////////////////////////////////////////////////////////////////////////
    // Permisos temporales - módulo productos
function verificarYEditar(id) {
    API.get(`productos/verificarPermiso?modulo=productos&accion=editar&id_registro=${id}`).then(res => {
        if (res.autorizado) editarProducto(id);
        else bloquearAccion('editar', id);
    });
}

function verificarYEliminar(id) {
    API.get(`productos/verificarPermiso?modulo=productos&accion=eliminar&id_registro=${id}`).then(res => {
        if (res.autorizado) eliminarProducto(id);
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
            formData.append("modulo", "productos");
            formData.append("accion", accion);
            formData.append("id_registro", result.value === 'único' ? idRegistro : '');

            API.post("productos/solicitarPermiso", formData).then((data) => {
                if (data.success) {
                    Swal.fire("Solicitud enviada", data.msg, "success");
                } else {
                    console.error("Error en la solicitud:", data);
                    Swal.fire({
                        icon: "error",
                        title: "Error",
                        text: `${data.msg}\n${data.error ?? ''}`
                    });
                }
            }).catch((e) => {
                console.error("Error de red:", e);
                Swal.fire("Error", "Error de red: " + e.message, "error");
            });
        }
    });
}
function quitarImagenFrontal() {
    previewImagen.src = "public_html/img/no-image.png";
    document.querySelector("#foto_producto").value = ""; // limpia el input hidden
    document.querySelector("#foto_producto_file").value = ""; // limpia el file input
    document.querySelector("#btnQuitarFrontal").classList.add("d-none");
}

function quitarImagenTrasera() {
    previewImagenTrasera.src = "public_html/img/no-image.png";
    document.querySelector("#foto_producto_trasera").value = "";
    document.querySelector("#foto_producto_trasera_file").value = "";
    document.querySelector("#btnQuitarTrasera").classList.add("d-none");
}


//////////BOTON AYUDA///////////
document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyuda");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Cómo llenar el formulario de Productos?',
                html: `
                    <div style="text-align: left; font-size: 17px;">
                        <p><strong>Nombre del producto:</strong><br>
                        Campo para ingresar el nombre del producto.<br>
                        <em>Ejemplo: Camisas, Pulseras, Jarrón</em></p>

                        <p><strong>Material del producto:</strong><br>
                        Especifica el material principal del producto.<br>
                        <em>Ejemplo: Algodón, Madera, Barro</em></p>

                        <p><strong>Proveedor:</strong><br>
                        Menú desplegable para seleccionar al proveedor responsable.<br>
                        <em>Ejemplo: Ana Pérez</em></p>

                        <p><strong>Línea del producto:</strong><br>
                        Permite elegir la línea a la que pertenece el producto.<br>
                        <em>Ejemplo: Textiles, Cerámica</em></p>

                        <p><strong>Existencia del producto:</strong><br>
                        Indica cuántas unidades del producto hay disponibles.<br>
                        <em>Ejemplo: 15</em></p>

                        <p><strong>Proceso de fabricación:</strong><br>
                        Define si el producto es hecho a mano o en fábrica.<br>
                        <em>Ejemplo: Hecho manualmente</em></p>

                        <p><strong>Seleccionar imagen frontal:</strong><br>
                        Botón para subir la imagen principal del producto.</p>

                        <p><strong>Seleccionar imagen trasera:</strong><br>
                        Botón para subir la imagen vista posterior del producto.</p>

                        <hr>

                        <p><strong>Cancelar:</strong><br>
                        Cierra el formulario sin guardar cambios.</p>

                        <p><strong>Guardar:</strong><br>
                        Registra el nuevo producto en el sistema con los datos ingresados.</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 700
            });
        });
    }
});
