// Obtenemos el elemento de la ventana modal por su ID
var modal = document.getElementById("Modal");

// Obtiene el botón que abre la ventana modal por su ID
var btn = document.getElementById("Abrir");

// Obtiene el primer elemento con la clase "close" (el botón de cierre)
var span = document.getElementsByClassName("cerrar")[0];

// Cuando el usuario hace clic en el botón "Abrir"
btn.onclick = function() {
    // Cambia el estilo de la modal para que se muestre (display: block)
    modal.style.display = "block";//será visible y ocupará espacio en el diseño de la página.//
}

// Cuando el usuario hace clic en el botón de cierre 
span.onclick = function() {
    // Cambia el estilo de la modal para que se oculte (display: none)
    modal.style.display = "none";//
}

//el onclick  controlador de eventos se utiliza para función o un bloque de código 
//cuando un usuario hace clic en un elemento HTML.

//funcion:realizan una tarea especifica
//metodo:está asociada a un objeto o clase , objeto es un como un encapsulamiento que contine las propiedades,
//y caracteristicasde una clase