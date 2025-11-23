// if (typeof dataTable === "undefined") {
//     dataTable = new DataTable("#contentTable", {
//         language: {
//             info: false,
//             infoEmpty: "No hay registros",
//             infoFiltered: "(filtrado desde _MAX_)",
//             lengthMenu: "Mostrar _MENU_",
//             zeroRecords: "No hay registros encontrados",
//             search: "Buscar:",
//             paginate: {
//                 first: "<<",
//                 last: ">>",
//                 next: ">",
//                 previous: "<"
//             }
//         }
//     });
// } else {
//     window.location.reload(); // Recargamos la página si ya está inicializada
// }

// function inicializarDataTables() {
//     $('#contentTable').DataTable({
//         language: {
//             url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json"
//         }
//     });
// }

// Inicializar DataTable en la tabla #contentTable
// function inicializarDataTable() {
//     // Verificar si DataTable ya está inicializado
//     if ($.fn.DataTable.isDataTable("#contentTable")) {
//         $('#contentTable').DataTable().destroy(); // Destruir la instancia previa
//     }

//     // Reinicializar DataTable con configuración en español
//     $('#contentTable').DataTable({
//         language: {
//             info: "_PAGE_ de _PAGES_",
//             infoEmpty: "No hay registros",
//             infoFiltered: "(filtrado desde _MAX_ registros totales)",
//             lengthMenu: "Mostrar _MENU_ registros",
//             zeroRecords: "No hay registros encontrados",
//             search: "Buscar:",
//             paginate: {
//                 first: "Primero",
//                 last: "Último",
//                 next: "Siguiente",
//                 previous: "Anterior"
//             }
//         }
//     });
// }

// // Ejecutar la inicialización al cargar el documento

// $('#contentTable').DataTable({
//     language: {
//         url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json"
//     },
//     paging: true, // Activa/desactiva la paginación
//     searching: true, // Activa/desactiva el buscador
//     info: false, // Activa/desactiva la información de registros
//     lengthChange: false // Oculta el selector de registros por página
// });


// $(document).ready(function () {
//     $('#contentTable').DataTable({
//         paging: true, // Activa la paginación
//         searching: true, // Activa el buscador
//         info: false, // Desactiva la información de la tabla (ej. "Mostrando 1 a 10 de X registros")
//         lengthChange: false, // Desactiva el selector de número de registros por página
//         language: {
//             url: "https://cdn.datatables.net/plug-ins/1.13.4/i18n/es-ES.json"
//         }
//     });
// });
