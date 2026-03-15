document.addEventListener("DOMContentLoaded", function () {

    const elemento = document.getElementById("saludo");

    if (elemento) {

        const hora = new Date().getHours();
        let saludo = "";

        if (hora >= 6 && hora < 12) {
            saludo = "¡Buenos días!";
        } else if (hora >= 12 && hora < 19) {
            saludo = "¡Buenas tardes!";
        } else {
            saludo = "¡Buenas noches!";
        }

        elemento.textContent = saludo;

    }

});
const menuToggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.nav');

menuToggle.addEventListener('click', () => {
    nav.classList.toggle('active');
});






const btnAgregar = document.querySelector(".btn-add-small");

btnAgregar.addEventListener("click", function(){

let nombre = prompt("Nombre de la materia:");

if(nombre == null || nombre == ""){
return;
}

let colores = ["#3b82f6","#10b981","#f59e0b","#ec4899","#8b5cf6"];
let color = colores[Math.floor(Math.random()*colores.length)];

let form = document.createElement("form");
form.method = "POST";
form.action = "/Studysmart/materias.php";
let inputNombre = document.createElement("input");
inputNombre.type = "hidden";
inputNombre.name = "nombre";
inputNombre.value = nombre;

let inputColor = document.createElement("input");
inputColor.type = "hidden";
inputColor.name = "color";
inputColor.value = color;

form.appendChild(inputNombre);
form.appendChild(inputColor);

document.body.appendChild(form);
form.submit();

});