// Crear constantes para elementos HTML
const mensaje = document.querySelector("#mensaje");
const form = document.querySelector("#formLogin");

// Configurar los eventos
form.addEventListener("submit", login);

// Definir las funciones
async function login(event) {
    event.preventDefault(); // Cancela el comportamiento predeterminado del evento submit
    const API = new Api();
    const formData = new FormData(form);
    API.post("login/validar", formData).then( //Cambio realizado de (formData, "login/validar") a ("login/validar" a formData) 
        (data) => {
            console.log(data); // Verifica los datos devueltos por el servidor
            if (data.success) { // Corregido de "sucess" a "success"
                window.location = data.url;
            } else {
                mensaje.innerHTML = data.msg;
                mensaje.classList.remove("d-none");
                setTimeout(() => {
                    mensaje.classList.add("d-none");
                }, 5000);
            }
        }
    ).catch(
        (error) => {
            console.error("Error en la petición de validar", error);
        }
    );
}  
