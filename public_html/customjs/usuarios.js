// Variables globales y selectores
const btnNew = document.querySelector("#btnAgregar");
const panelDatos = document.querySelector("#contentList");
const panelForm = document.querySelector("#contentForm");
const btnCancelar = document.querySelector("#btnCancelar");
const contentTable = document.querySelector("#contentTable tbody");
const formUsuario = document.querySelector("#formUsuario");
const API = new Api();

// Configuración de eventos
if (btnNew) btnNew.addEventListener("click", agregarUsuario);
if (btnCancelar) btnCancelar.addEventListener("click", cancelarUsuario);
if (formUsuario) formUsuario.addEventListener("submit", guardarUsuario);


// Función para mostrar el mensaje de alerta de cambio de contraseña
function mostrarAlertaCambioContraseña() {
    Swal.fire({
        icon: "success",
        title: "Cambio de Contraseña",
        text: "Para cambiar la contraseña, por favor, selecciona el botón 'Cambiar Contraseña' al final del formulario."
    });
}

// Función de agregar usuario
function agregarUsuario() {
    document.getElementById("formTitle").innerText = "Agregar Usuario";
    
    const nombreUsuarioField = document.querySelector("#nombre_usuario");
    nombreUsuarioField.removeAttribute("readonly"); // Hacer siempre editable en modo agregar
    nombreUsuarioField.removeEventListener("focus", mostrarAlertaBloqueo); // Remover el evento de alerta

    // Configuración para el modo de agregar usuario
    const contraseñaUsuario = document.getElementById("contraseña_usuario");
    if (contraseñaUsuario) {
        contraseñaUsuario.value = ""; // Limpiar el valor
        contraseñaUsuario.removeEventListener("click", mostrarAlertaCambioContraseña); // Quitar el mensaje de alerta
    }

    const botonCambiarContraseña = document.getElementById("botonCambiarContraseña");
    if (botonCambiarContraseña) botonCambiarContraseña.classList.add("d-none");

    if (panelDatos) panelDatos.classList.add("d-none");
    if (panelForm) panelForm.classList.remove("d-none");

    limpiarForm();
}

// Función de cancelar usuario
function cancelarUsuario() {
    if (panelDatos) panelDatos.classList.remove("d-none");
    if (panelForm) panelForm.classList.add("d-none");
    cargarDatos(); // Recarga la lista después de cancelar
}
// Función de cargar datos de usuarios
function cargarDatos() {
    API.get("usuarios/getAll")
        .then((data) => {
            if (!data.success) {
                Swal.fire("Error", data.msg || "Error en la carga de datos", "error");
                return;
            }
            if (contentTable) contentTable.innerHTML = ""; // Limpiar la tabla antes de llenarla
            crearTabla(data.records);
        })
        .catch((e) => {
            console.error("Error en la conexión:", e);
            Swal.fire("Error", "No se pudo cargar la lista de usuarios. Verifique la conexión o la configuración del servidor.", "error");
        });
}

// Función para crear la tabla de usuarios
function crearTabla(records) {
    let html = "";
    records.forEach((item, index) => {
        html += `
            <tr>
                <td>${index + 1}</td>
                <td>${item.nombre_usuario}</td>
                <td>${item.fechacreacion_usuario}</td>
                <td>${item.tipo_usuario_nombre || "Sin asignar"}</td>
                <td>${item.nombre_empleado || "Sin asignar"}</td> <!-- Mostrar nombre o texto alternativo -->
                <td>
                    <button type="button" class="btn btn-primary" onclick="editarUsuario(${item.id_usuario})">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" class="btn btn-danger" onclick="eliminarUsuario(${item.id_usuario}, '${item.nombre_usuario}')">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
    contentTable.innerHTML = html;

    // Inicializa DataTable si no está inicializado
    // Inicializa DataTable nuevamente
    $('#contentTable').DataTable({
        destroy: true, // Asegura que no haya conflictos con instancias previas
        order: [[0, 'asc']], // Ordena automáticamente por la primera columna (números)
        language: {
            info: 'Mostrando página _PAGE_ de _PAGES_',
            infoEmpty: 'No hay registros disponibles',
            infoFiltered: '(Filtrar de _MAX_ registros totales)',
            search: "Buscar:",
            lengthMenu: 'Mostrar _MENU_ registros por página',
            zeroRecords: 'Nothing found - sorry'
        }
    });
}


// Función para guardar usuario
function guardarUsuario(event) {
    event.preventDefault();

     // Validar que la fecha de creación no esté vacía
     const fechaCreacion = document.getElementById("fechacreacion_usuario").value.trim();
     if (!fechaCreacion) {
         Swal.fire({
             icon: "error",
             title: "Campo obligatorio",
             text: "Por favor, completa la fecha de creación."
         });
         return; // Detenemos la ejecución si no se completa la fecha
     }
 
    const contraseña = document.getElementById("contraseña_usuario").value;

    // Validar longitud mínima de la contraseña
    if (contraseña.length < 6) {
        Swal.fire({
            icon: "error",
            title: "Contraseña Inválida",
            text: "La contraseña debe tener al menos 6 caracteres."
        });
        return; // Detiene la ejecución si no cumple con la validación
    }

    const nombreUsuario = document.getElementById("nombre_usuario").value.trim();

    // Validar que el nombre de usuario solo contenga letras, números y espacios
    if (!/^[a-zA-Z0-9\s]+$/.test(nombreUsuario)) {
        Swal.fire({
            icon: "error",
            title: "Nombre de usuario inválido",
            text: "El nombre de usuario solo puede contener letras, números y espacios."
        });
        return; // Detenemos la ejecución si no cumple la validación
    }
    
    
    const formData = new FormData(formUsuario);
        
    API.post("usuarios/save", formData).then((data) => {
        console.log(data); // Mostrar la respuesta del backend
        if (data.success) {
            Swal.fire({
                icon: "success",
                text: data.msg
            }).then(() => {
                location.reload(); // Recarga completa del navegador después de mostrar el mensaje de éxito
            });
            cancelarUsuario();
        } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: data.msg
            });
        }
    }).catch((e) => {
        console.error("Error guardando datos:", e);
    });
}

// Función para limpiar el formulario
function limpiarForm() {
    if (formUsuario) formUsuario.reset();
    document.querySelector("#id_usuario").value = "0";
}

function editarUsuario(id) {
    document.getElementById("formTitle").innerText = "Editar Usuario";

    const contraseñaUsuario = document.getElementById("contraseña_usuario");
    if (contraseñaUsuario) {
        contraseñaUsuario.value = "********"; // Mostrar asteriscos como marcador de contraseña
        contraseñaUsuario.addEventListener("click", mostrarAlertaCambioContraseña); // Agregar el mensaje de alerta
    }

    const botonCambiarContraseña = document.getElementById("botonCambiarContraseña");
    if (botonCambiarContraseña) botonCambiarContraseña.classList.remove("d-none");

    if (panelDatos) panelDatos.classList.add("d-none");
    if (panelForm) panelForm.classList.remove("d-none");

    limpiarForm();
    API.get("usuarios/getOneUser?id=" + id).then((data) => {
        if (data.success) {
            mostrarDatosForm(data.records); // Usar data.records directamente como objeto

            //  Asegurarse que el ID esté en el modal también
            document.querySelector("#formCambioContraseña #id_usuario_modal").value = id;

        } else {
            Swal.fire({
                icon: "error",
                title: "Error",
                text: data.msg
            });
        }
    }).catch((e) => {
        console.error("Error al obtener el usuario:", e);
    });
}

function mostrarDatosForm(record) {
    const nombreUsuarioField = document.querySelector("#nombre_usuario");
    const contraseñaField = document.querySelector("#contraseña_usuario");
    const fechaCreacionField = document.querySelector("#fechacreacion_usuario");
    const tipoUsuarioField = document.querySelector("#tipo_usuario");
    const empleadoField = document.querySelector("#empleado_id");
    const idUsuarioField = document.querySelector("#id_usuario");

    if (nombreUsuarioField) nombreUsuarioField.value = record.nombre_usuario || '';
    if (contraseñaField) contraseñaField.value = "********"; // Proteger la contraseña
    if (fechaCreacionField) fechaCreacionField.value = record.fechacreacion_usuario || '';
    if (tipoUsuarioField) tipoUsuarioField.value = record.t_tipousuario_id_tipousuario || '';
    if (empleadoField) empleadoField.value = record.t_empleado_id_empleado || '';
    if (idUsuarioField) idUsuarioField.value = record.id_usuario || '0';
}


// Función para mostrar alerta
function mostrarAlertaBloqueo() {
    Swal.fire({
        icon: "success",
        title: "Campo Bloqueado",
        text: "No puedes editar el nombre del Administrador."
    });
}


// Función para eliminar usuario
function eliminarUsuario(id, tipoUsuario) {
    // Validar si el tipo de usuario es "Administrador"
    if (tipoUsuario === "Administrador") {
        Swal.fire({
            icon: "warning",
            title: "Acción no permitida",
            text: "No puedes eliminar a un usuario con rol Administrador."
        });
        return; // Detiene la ejecución si es un Administrador
    }

    Swal.fire({
        title: "¿Estás seguro de eliminar este usuario?",
        showDenyButton: true,
        confirmButtonText: "Sí",
        denyButtonText: "No"
    }).then((resultado) => {
        if (resultado.isConfirmed) {
            API.get("usuarios/deleteUser?id=" + id).then((data) => {
                if (data.success) {
                    Swal.fire({
                        icon: "success",
                        title: "Usuario eliminado",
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
            }).catch((e) => {
                console.error("Error:", e);
            });
        }
    });
}

//Hubo Cambios
// Función para guardar el cambio de contraseña desde el modal (SOLO NUEVA CONTRASEÑA)
function guardarCambioContraseña() {

    const id_usuario = document.getElementById("id_usuario_modal").value;
    const nueva_contraseña = document.getElementById("nueva_contraseña").value;

    // Validar que se haya ingresado la nueva contraseña
    if (!nueva_contraseña) {
        Swal.fire("Error", "Por favor, ingrese la nueva contraseña.", "error");
        return;
    }

    // Validar longitud mínima de la nueva contraseña
    if (nueva_contraseña.length < 6) {
        Swal.fire("Error", "La nueva contraseña debe tener al menos 6 caracteres.", "error");
        return;
    }
    //Validar el maximo de caracteres
    if (nueva_contraseña.length > 30) {
    Swal.fire("Error", "La nueva contraseña no puede tener más de 30 caracteres.", "error");
    return;
     }
     
    // Preparar los datos para el envío
    const formData = new FormData();
    formData.append("id_usuario", id_usuario);
    formData.append("nueva_contraseña", nueva_contraseña);

    // Enviar datos al servidor para cambiar la contraseña
    API.post("usuarios/cambiarContraseña", formData).then((data) => {

        if (data.success) {
            Swal.fire("Éxito", data.msg, "success");
            document.getElementById("formCambioContraseña").reset(); // Limpiar el formulario
            const modal = bootstrap.Modal.getInstance(document.getElementById("modalCambiarContraseña")); // Cerrar modal
            modal.hide();
            cancelarUsuario(); // Volver a la lista de usuarios
        } else {
            Swal.fire("Error", data.msg, "error");
        }
    }).catch((e) => {
        console.error("Error al cambiar la contraseña:", e);
    });
}



function cargarDatosFormulario() {
    API.get("usuarios/obtenerDatosFormulario").then((data) => {
        // Llenar el select de tipo de usuario
        const tipoUsuarioSelect = document.getElementById("tipo_usuario");
        tipoUsuarioSelect.innerHTML = "<option value='' selected disabled>Seleccione un tipo de usuario</option>";
        
        data.tiposUsuario.forEach((tipo) => {
            const option = document.createElement("option");
            option.value = tipo.id_tipousuario;
            option.text = tipo.nombre_tipousuario;
            tipoUsuarioSelect.appendChild(option);
        });

        // Llenar el select de empleados
        const empleadoSelect = document.getElementById("empleado_id");
        empleadoSelect.innerHTML = "<option value='' selected disabled>Seleccione un empleado</option>";
        
        data.empleados.forEach((empleado) => {
            const option = document.createElement("option");
            option.value = empleado.id_empleado;
            option.text = empleado.nombre_empleado;
            empleadoSelect.appendChild(option);
        });
    }).catch((error) => {
        console.error("Error al cargar los datos del formulario", error);
    });
}
 
// Función para mostrar/ocultar contraseña
function configurarTogglePassword() {
    const passwordField = document.getElementById("contraseña_usuario");
    const togglePasswordButton = document.getElementById("togglePassword");
    
    togglePasswordButton.addEventListener("click", function () {
        // Alternar el tipo de campo entre "password" y "text"
        if (passwordField.type === "password") {
            passwordField.type = "text";
            togglePasswordButton.innerHTML = '<i class="bi bi-eye-slash"></i>'; // Cambiar icono a 'eye-slash'
        } else {
            passwordField.type = "password";
            togglePasswordButton.innerHTML = '<i class="bi bi-eye"></i>'; // Cambiar icono a 'eye'
        }
    });
}
// Llama a cargarDatosFormulario cuando el DOM esté listo
document.addEventListener("DOMContentLoaded", function() {
    cargarDatos();
    cargarDatosFormulario(); // Llama a esta función para cargar los selects
    configurarTogglePassword();
    configurarContadores();
});

// Función para alternar la visibilidad de las contraseñas
document.querySelectorAll(".toggle-password").forEach((button) => {
    button.addEventListener("click", function () {
        const target = document.querySelector(this.dataset.target);
        const icon = this.querySelector("i");

        if (target.type === "password") {
            target.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            target.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    });
});
//Se agrego
function configurarContadores() {
    // Campo principal
    const inputPrincipal = document.querySelector("#contraseña_usuario");
    const contadorPrincipal = document.querySelector("#contadorPrincipal");

    if (inputPrincipal && contadorPrincipal) {
        const actualizarContador = () => {
            contadorPrincipal.innerText = `${inputPrincipal.value.length} / 30 caracteres`;
        };

        // Se actualiza cada vez que se escribe
        inputPrincipal.addEventListener("input", actualizarContador);

        // Se actualiza incluso si el campo ya viene con texto como "********"
        actualizarContador();
    }

    // Campo del modal
    const inputModal = document.querySelector("#nueva_contraseña");
    const contadorModal = document.querySelector("#contadorModal");

    if (inputModal && contadorModal) {
        const actualizarContadorModal = () => {
            contadorModal.innerText = `${inputModal.value.length} / 30 caracteres`;
        };

        inputModal.addEventListener("input", actualizarContadorModal);
        actualizarContadorModal();
    }
}

/////////////BOTON AYUDA///////////
document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyudaUsuarios");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Qué hace el módulo "Usuario"?',
                html: `
                    <div style="text-align: left; font-size: 18px;">
                        <p><strong>• Usuario:</strong> Aquí se debe ingresar el nombre de usuario que se utilizará para iniciar sesión en el sistema.<br><em>Ejemplo: Lopez, AnaMorales</em></p>
                        <p><strong>• Contraseña:</strong> Ingrese una contraseña segura para el nuevo usuario.<br><em>Ejemplo: Lopez2024</em></p>
                        <p><strong>• Fecha de Creación:</strong> Seleccione la fecha en la que se está creando el usuario.<br><em>Ejemplo: 28/05/2025</em></p>
                        <p><strong>• Tipo de Usuario:</strong> Seleccione el rol o tipo de usuario que definirá sus permisos dentro del sistema.<br><em>Ejemplo: Administrador, Empleado</em></p>
                        <p><strong>• Nombre del Empleado:</strong> Seleccione el nombre del empleado al que se asociará este usuario.<br><em>Ejemplo: Carlos Méndez, Laura Pérez</em></p>
                        <p><strong>• Botón Cancelar:</strong> Cancela el registro y regresa a la vista anterior sin guardar cambios.<br><em>Ejemplo: si te equivocaste al llenar el formulario y deseas volver</em></p>
                        <p><strong>• Botón Guardar:</strong> Guarda todos los datos ingresados y crea el nuevo usuario en el sistema.<br><em>Ejemplo: después de llenar correctamente todos los campos</em></p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 600
            });
        });
    }
});


////////FORMULARIO CAMBIAR CONTRASEÑA//////

document.addEventListener("DOMContentLoaded", function () {
    const btnAyuda = document.getElementById("btnAyudaContra");

    if (btnAyuda) {
        btnAyuda.addEventListener("click", function () {
            Swal.fire({
                title: '¿Qué hace esta ventana?',
                html: `
                     <div style="text-align: justify; font-size: 18px;">
                        <p><strong>Nueva Contraseña:</strong> Ingrese la nueva contraseña que desea asignar al usuario. Debe contener al menos 6 caracteres.</p>
                        <p>Puedes hacer clic en el ícono del <i class="bi bi-eye"></i> para mostrar u ocultar la contraseña mientras la escribes.</p>
                        <p>Una vez ingresada, haz clic en el botón <strong>“Guardar Cambio”</strong> para actualizar la contraseña. Si no se cumplen los requisitos, el sistema no permitirá guardar la nueva clave.</p>
                        <p class="text-danger"><strong>Nota:</strong> El usuario Administrador o Empleado debe guardar su nueva contraseña en un lugar seguro, ya que no existe una opción de recuperación de contraseña en el sistema.</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Entendido',
                width: 600
            });
        });
    }
});
